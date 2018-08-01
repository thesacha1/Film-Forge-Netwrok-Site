<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\UserBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @ORM\Entity(
 *     repositoryClass="MatutinoFilms\UserBundle\Repository\VideoRepository"
 * )
 * @ORM\Table(
 *     name="`user_video`",
 *     indexes={
 *          @ORM\Index(
 *              name="idx_slug",
 *              columns={"slug"}
 *          ),
 *          @ORM\Index(
 *              name="idx_slug_enabled",
 *              columns={"slug", "enabled"}
 *          )
 *     }
 * )
 * @Vich\Uploadable
 */
class Video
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
     *     name="`type`",
     *     type="string",
     *     length=100,
     *     nullable=false
     * )
     */
    protected $type;

    /**
     * @ORM\Column(
     *     name="source",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $source;

    /**
     * @ORM\Column(
     *     name="source_id",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $sourceId;

    /**
     * @ORM\Column(
     *     name="plugin",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $plugin;

    /**
     * @ORM\Column(
     *     name="code",
     *     type="string",
     *     length=512,
     *     nullable=true
     * )
     */
    protected $code;

    /**
     * @ORM\Column(
     *     name="link",
     *     type="string",
     *     length=100,
     *     nullable=true,
     *     options={"default": "none"}
     * )
     */
    protected $link = false;

    /**
     * @ORM\Column(
     *     name="link_type",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $linkType;

    /**
     * @ORM\Column(
     *     name="link_code",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $linkCode;

    /**
     * @ORM\ManyToOne(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="videos",
     *     fetch="EXTRA_LAZY",
     *     cascade={"persist"}
     * )
     * @ORM\JoinColumn(
     *     name="user_id",
     *     referencedColumnName="id"
     * )
     */
    private $user;

    /**
     * @ORM\Column(
     *     name="image",
     *     type="string",
     *     length=250,
     *     nullable=true,
     *     options={"default": "placeholder.jpg"}
     * )
     */
    protected $image;

    /**
     * @Assert\File(mimeTypes={
     *     "image/jpeg",
     *     "image/png",
     * })
     * @Vich\UploadableField(
     *     mapping="video_image",
     *     fileNameProperty="image"
     * )
     */
    protected $imageObject;

    /**
     * @ORM\Column(
     *     name="use_imdb",
     *     type="boolean",
     *     options={"default": false},
     *     nullable=true
     * )
     */
    protected $useIMDB = false;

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
     * ProjectAudience constructor.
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

    /**
     * @return mixed
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param mixed $type
     */
    public function setType($type)
    {
        $this->type = $type;
    }

    /**
     * @return mixed
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * @param mixed $code
     */
    public function setCode($code)
    {
        $this->code = $code;
    }

    /**
     * @return mixed
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * @param mixed $user
     */
    public function setUser($user)
    {
        $this->user = $user;
    }

    /**
     * @return mixed
     */
    public function getImdb()
    {
        return $this->imdb;
    }

    /**
     * @param mixed $imdb
     */
    public function setImdb($imdb)
    {
        $this->imdb = $imdb;
    }

    /**
     * @return mixed
     */
    public function getImage()
    {
        return $this->image;
    }

    /**
     * @param mixed $image
     */
    public function setImage($image)
    {
        $this->image = $image;
    }

    /**
     * @return mixed
     */
    public function getImageObject()
    {
        return $this->imageObject;
    }

    /**
     * @param mixed $imageObject
     */
    public function setImageObject(File $imageObject)
    {
        $this->imageObject = $imageObject;

        if ($imageObject) {
            $this->updated = new \DateTime('now');
        }
    }

    /**
     * @return mixed
     */
    public function getUseIMDB()
    {
        return $this->useIMDB;
    }

    /**
     * @param mixed $useIMDB
     */
    public function setUseIMDB($useIMDB)
    {
        $this->useIMDB = $useIMDB;
    }

    /**
     * @return mixed
     */
    public function getSource()
    {
        return $this->source;
    }

    /**
     * @param mixed $source
     */
    public function setSource($source)
    {
        $this->source = $source;
    }

    /**
     * @return mixed
     */
    public function getSourceId()
    {
        return $this->sourceId;
    }

    /**
     * @param mixed $sourceId
     */
    public function setSourceId($sourceId)
    {
        $this->sourceId = $sourceId;
    }

    /**
     * @return mixed
     */
    public function getPlugin()
    {
        return $this->plugin;
    }

    /**
     * @param mixed $plugin
     */
    public function setPlugin($plugin)
    {
        $this->plugin = $plugin;
    }

    /**
     * @return mixed
     */
    public function getLinkType()
    {
        return $this->linkType;
    }

    /**
     * @param mixed $linkType
     */
    public function setLinkType($linkType)
    {
        $this->linkType = $linkType;
    }

    /**
     * @return mixed
     */
    public function getLinkCode()
    {
        return $this->linkCode;
    }

    /**
     * @param mixed $linkCode
     */
    public function setLinkCode($linkCode)
    {
        $this->linkCode = $linkCode;
    }

    /**
     * @return mixed
     */
    public function getLink()
    {
        return $this->link;
    }

    /**
     * @param mixed $link
     */
    public function setLink($link)
    {
        $this->link = $link;
    }
}
