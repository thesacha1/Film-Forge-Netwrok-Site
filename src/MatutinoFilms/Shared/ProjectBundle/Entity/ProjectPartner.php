<?php
namespace MatutinoFilms\ProjectBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class ProjectPartner
 * @package MatutinoFilms\ProjectBundle\Entity
 * @ORM\Entity(
 *     repositoryClass="MatutinoFilms\ProjectBundle\Repository\ProjectPartnerRepository"
 * )
 * @ORM\Table(
 *     name="`project_partner`",
 *     indexes={
 *          @ORM\Index(
 *              name="idx_slug",
 *              columns={"slug"}
 *          ),
 *          @ORM\Index(
 *              name="idx_enabled",
 *              columns={"enabled"}
 *          ),
 *          @ORM\Index(
 *              name="idx_slug_enabled",
 *              columns={"slug", "enabled"}
 *          )
 *     }
 * )
 * @Vich\Uploadable
 */
class ProjectPartner
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @Gedmo\Slug(
     *     fields={"label"},
     *     updatable=true
     * )
     * @ORM\Column(
     *     name="`slug`",
     *     type="string",
     *     length=128
     * )
     */
    protected $slug;

    /**
     * @ORM\Column(
     *     name="`label`",
     *     type="string",
     *     length=150
     * )
     */
    protected $label;
  
    /**
     * @ORM\Column(
     *     name="`website`",
     *     type="string",
     *     length=255,
     *     nullable=true
     * )
     */
    protected $website;
  
    /**
     * @ORM\Column(
     *     name="`email`",
     *     type="string",
     *     length=255,
     *     nullable=true
     * )
     */
    protected $email;
    
    /**
     * @ORM\Column(
     *     name="`telephone`",
     *     type="string",
     *     length=50,
     *     nullable=true
     * )
     */
    protected $telephone;
  
    /**
     * @ORM\Column(
     *     name="`enabled`",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    private $enabled = true;

    /**
     * @ORM\ManyToMany(
     *      targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *      mappedBy="partners"
     * )
     */
    private $projects;


    /**
     * @ORM\Column(
     *     name="`logo`",
     *     type="string",
     *     length=250
     * )
     */
    protected $logo;

    /**
     * @Assert\File(mimeTypes={
     *     "image/jpeg",
     *     "image/jpg",
     *     "image/png"
     * })
     * @Vich\UploadableField(
     *     mapping="partner_logo",
     *     fileNameProperty="logo"
     * )
     */
    protected $logoImage;


    /**
     * @return mixed
     */
    public function getLogo()
    {
        return $this->logo;
    }

    /**
     * @param mixed $logo
     */
    public function setLogo($logo)
    {
        $this->logo = $logo;
    }

    /**
     * @return File
     */
    public function getLogoImage()
    {
        return $this->logoImage;
    }

    /**
     * @param File $logoImage
     * @throws \Exception
     */
    public function setLogoImage(File $logoImage = null)
    {
        $this->logoImage = $logoImage;

        if ($logoImage) {
            $this->updated = new \DateTime('now');
        }
    }

    /**
     * @ORM\Column(
     *     name="`updated`",
     *     type="datetime"
     * )
     * @Gedmo\Timestampable(
     *     on="update"
     * )
     */
    protected $updated;

    /**
     * @ORM\Column(
     *     name="`created`",
     *     type="datetime"
     * )
     * @Gedmo\Timestampable(
     *     on="create"
     * )
     */
    protected $created;

    /**
     * @return string
     */
    public function __toString()
    {
        return (string) $this->label;
    }

    /**
     * ProjectPartner constructor.
     */
    public function __construct()
    {
        $this->projects = new ArrayCollection();
    }

    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return mixed
     */
    public function getSlug()
    {
        return $this->slug;
    }

    /**
     * @param mixed $slug
     */
    public function setSlug($slug)
    {
        $this->slug = $slug;
    }

    /**
     * @return mixed
     */
    public function getLabel()
    {
        return $this->label;
    }

    /**
     * @param mixed $label
     */
    public function setLabel($label)
    {
        $this->label = $label;
    }
  
    /**
     * @return mixed
     */
    public function getWebsite()
    {
        return $this->website;
    }

    /**
     * @param mixed $website
     */
    public function setWebsite($website)
    {
        $this->website = $website;
    }
  
    /**
     * @return mixed
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * @param mixed $email
     */
    public function setEmail($email)
    {
        $this->email = $email;
    }
  
    /**
     * @return mixed
     */
    public function getTelephone()
    {
        return $this->telephone;
    }

    /**
     * @param mixed $telephone
     */
    public function setTelephone($telephone)
    {
        $this->telephone = $telephone;
    }

    /**
     * @return mixed
     */
    public function getEnabled()
    {
        return $this->enabled;
    }

    /**
     * @param mixed $enabled
     */
    public function setEnabled($enabled)
    {
        $this->enabled = $enabled;
    }

    /**
     * @return mixed
     */
    public function getProjects()
    {
        $projects = new ArrayCollection();

        if (false === is_null($this->projects)) {
            if ($this->projects->count() > 0) {
                foreach ($this->projects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        $sort = new Criteria(null, ['position' => Criteria::ASC]);
        return $projects->matching($sort);
    }

    /**
     * @param mixed $projects
     * @return $this
     */
    public function setProjects($projects)
    {
        if (0 < count($projects)) {
            foreach ($projects as $project) {
                $this->projects->add($project);
            }
        }

        return $this;
    }

    /**
     * @param Project $project
     * @return $this
     */
    public function addProject(Project $project)
    {
        if (false === $this->projects instanceof ArrayCollection) {
            $this->projects = new ArrayCollection();
        }

        if(0 === $this->projects->count()) {
            $this->projects->add($project);
        } else {
            if (false === $this->projects->contains($project)) {
                $this->projects->add($project);
            }
        }

        return $this;
    }

    /**
     * @param Project $project
     */
    public function removeProject(Project $project)
    {
        if (true === $this->projects->contains($project)) {
            $this->projects->removeElement($project);
        }
    }

    /**
     * @return mixed
     */
    public function getUpdated()
    {
        return $this->updated;
    }

    /**
     * @param mixed $updated
     */
    public function setUpdated($updated)
    {
        $this->updated = $updated;
    }

    /**
     * @return mixed
     */
    public function getCreated()
    {
        return $this->created;
    }

    /**
     * @param mixed $created
     */
    public function setCreated($created)
    {
        $this->created = $created;
    }
}
