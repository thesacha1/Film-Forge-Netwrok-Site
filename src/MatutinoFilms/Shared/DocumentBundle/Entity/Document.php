<?php
namespace MatutinoFilms\DocumentBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use MatutinoFilms\UserBundle\Entity\User;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @ORM\Entity(
 *     repositoryClass="MatutinoFilms\DocumentBundle\Repository\DocumentRepository"
 * )
 * @ORM\Table(
 *     name="`document`",
 *     indexes={
 *         @ORM\Index(name="idx_enabled", columns={"enabled"})
 *     }
 * )
 * @Vich\Uploadable
 */
class Document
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
     *     fields={"title"},
     *     updatable=true
     *     )
     * @ORM\Column(
     *     name="`slug`",
     *     type="string",
     *     length=128
     *     )
     */
    protected $slug;

    /**
     * @ORM\Column(
     *     name="`title`",
     *     type="string",
     *     length=150
     *     )
     */
    protected $title;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="documents",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="documents_users"
     * )
     */
    protected $users;

    /**
     * @ORM\Column(
     *     name="`lock_user`",
     *     type="boolean",
     *     options={"default": false},
     *     nullable=true
     *     )
     */
    protected $lockUser = false;

    /**
     * @ORM\ManyToOne(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     inversedBy="documents",
     *     fetch="EAGER"
     * )
     * @ORM\JoinColumn(
     *     name="`project_id`",
     *     referencedColumnName="id"
     * )
     */
    protected $project;

    /**
     * @ORM\ManyToOne(
     *     targetEntity="MatutinoFilms\DocumentBundle\Entity\DocumentType",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinColumn(
     *     name="`type_id`",
     *     referencedColumnName="id"
     * )
     */
    protected $type;

    /**
     * @ORM\Column(
     *     name="`file_type`",
     *     type="string",
     *     length=50
     *     )
     */
    protected $fileType;

    /**
     * @ORM\Column(
     *     name="`file`",
     *     type="string",
     *     length=250
     *     )
     */
    protected $file;

    /**
     * @Assert\File(
     *      mimeTypes={
     *          "application/pdf",
     *          "application/epub+zip",
     *          "text/csv",
     *          "application/zip",
     *          "application/x-tar",
     *          "application/x-rar-compressed",
     *          "image/jpeg",
     *          "image/png",
     *          "image/gif",
     *          "text/plain",
     *          "application/msword",
     *          "application/vnd.ms-excel",
     *          "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
     *          "application/x-7z-compressed",
     *          "image/tiff",
     *      },
     *      maxSize="20M"
     * )
     * @Vich\UploadableField(
     *     mapping="project_document",
     *     fileNameProperty="file"
     * )
     */
    protected $fileObject;


    /**
     * @ORM\Column(
     *     name="`enabled`",
     *     type="boolean",
     *     options={"default": false},
     *     nullable=true
     *     )
     */
    protected $enabled = false;


    /**
     * @ORM\Column(
     *     name="`password`",
     *     type="string",
     *     length=255
     *     )
     */
    protected $password;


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
        return (string) $this->title;
    }

    /**
     * Document constructor.
     */
    public function __construct()
    {
        $this->users = new ArrayCollection();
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
     * @return $this
     */
    public function setSlug($slug)
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param mixed $title
     * @return $this
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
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
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getUsers()
    {
        return $this->users;
    }

    /**
     * @param mixed $users
     * @return $this
     */
    public function setUsers($users)
    {
        if (0 < count($users)) {
            foreach ($users as $user) {
                $this->users->add($user);
            }
        }

        return $this;
    }

    /**
     * @param User $user
     * @return $this
     */
    public function addUser(User $user)
    {
        //var_dump($user->getEmail());
        $user->addDocument($this);

        if (false === $this->users->contains($user)) {
            $this->users->add($user);
        }

        return $this;
    }

    /**
     * @param User $user
     */
    public function removeUser(User $user)
    {
        if (true === $this->users->contains($user)) {
            $this->users->remove($user);
        }
    }

    /**
     * @return mixed
     */
    public function getProject()
    {
        return $this->project;
    }

    /**
     * @param mixed $project
     * @return $this
     */
    public function setProject($project)
    {
        $this->project = $project;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getFile()
    {
        return $this->file;
    }

    /**
     * @param mixed $file
     * @return $this
     */
    public function setFile($file)
    {
        $this->file = $file;

        return $this;
    }

    /**
     * @return File
     */
    public function getFileObject()
    {
        return $this->fileObject;
    }

    /**
     * @param $fileObject
     * @return $this
     * @throws \Exception
     */
    public function setFileObject($fileObject)
    {
        $this->fileObject = $fileObject;

        if ($fileObject) {
            $this->updated = new \DateTime('now');
        }

        return $this;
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
     * @return $this
     */
    public function setUpdated($updated)
    {
        $this->updated = $updated;

        return $this;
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
     * @return $this
     */
    public function setCreated($created)
    {
        $this->created = $created;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getFileType()
    {
        return $this->fileType;
    }

    /**
     * @param mixed $fileType
     */
    public function setFileType($fileType)
    {
        $this->fileType = $fileType;
    }

    /**
     * @return mixed
     */
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * @param mixed $password
     */
    public function setPassword($password)
    {
        $this->password = $password;
    }

    /**
     * @return bool
     */
    public function isLockUser()
    {
        return $this->lockUser;
    }

    /**
     * @param bool $lockUser
     */
    public function setLockUser($lockUser)
    {
        $this->lockUser = $lockUser;
    }
}
