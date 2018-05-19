<?php
namespace MatutinoFilms\DocumentBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @ORM\Entity()
 * @ORM\Table(
 *     name="`document_type`",
 *     indexes={
 *         @ORM\Index(name="find_enabled", columns={"enabled"})
 *     }
 * )
 */
class DocumentType
{
    /**
     * @ORM\Id
     * @ORM\Column(
     *     type="integer"
     * )
     * @ORM\GeneratedValue(
     *     strategy="AUTO"
     * )
     */
    protected $id;

    /**
     * @Gedmo\Slug(
     *     fields={"label"},
     *     updatable=true
     *     )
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
     *     )
     */
    protected $label;

    /**
     * @ORM\Column(
     *     name="`enabled`",
     *     type="boolean",
     *     options={"default": false},
     *     nullable=true
     * )
     */
    protected $enabled = false;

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
