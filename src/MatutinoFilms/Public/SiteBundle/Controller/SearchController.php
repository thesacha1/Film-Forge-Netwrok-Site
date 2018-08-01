<?php

namespace MatutinoFilms\SiteBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

/**
 * Class SearchController
 * @package MatutinoFilms\SiteBundle\Controller
 */
class SearchController extends Controller
{

    /**
     * @Route("/search", name="search")
     * @Template(template="views/search/search.html.twig")
     */
    public function searchAction(Request $request)
    {
        $query = $request->request->get('query');
        $type = $request->request->get('type');

        $data = $this->search($type, $query);


        return [
            'query' => $query,
            'type' => $type,
            'data' => $data
        ];
    }

    private function search($type, $query)
    {
        $em = $this->getDoctrine()->getManager(); // ...or getEntityManager() prior to Symfony 2.1
        $connection = $em->getConnection();

        $statements = [];

        switch ($type) {
            default:
            case 'all':
                $statements[] = "SELECT 'person' as `type`, `username` as `slug`,  CONCAT(`firstName`, ' ', `lastName`) as `label`, `short_biography` as `text` FROM `fos_user_user` USE INDEX (idx_search) WHERE CONCAT(firstName,' ',lastName) LIKE :query";
                $statements[] = "SELECT 'project' as `type`, `slug`, `title` as `label`, `log_line` as `text` FROM `project` USE INDEX (idx_search) WHERE `title` LIKE :query";
            break;
            case 'person':
                $statements[] = "SELECT 'person' as `type`, `username` as `slug`,  CONCAT(`firstName`, ' ', `lastName`) as `label`, `short_biography` as `text` FROM `fos_user_user` USE INDEX (idx_search) WHERE CONCAT(firstName,' ',lastName) LIKE :query";
                break;
            case 'project':
                $statements[] = "SELECT 'project' as `type`, `slug`, `title` as `label`, `log_line` as `text` FROM `project` USE INDEX (idx_search) WHERE `title` LIKE :query";
                break;
        }

        $sql = implode(' UNION ALL ', $statements);

        $statement = $connection->prepare($sql);
        $statement->bindValue('query', '%' . $query . '%');
        $statement->execute();
        return $statement->fetchAll();

    }
}