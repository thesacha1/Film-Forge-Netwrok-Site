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
use Doctrine\Common\Collections\Criteria;
use Gedmo\Mapping\Annotation as Gedmo;
use Doctrine\ORM\Mapping as ORM;
use MatutinoFilms\DocumentBundle\Entity\Document;
use MatutinoFilms\ProjectBundle\Entity\Project;
use Sonata\UserBundle\Entity\BaseUser;
use Sonata\UserBundle\Model\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @ORM\Entity(
 *     repositoryClass="MatutinoFilms\UserBundle\Repository\UserRepository"
 * )
 * @ORM\Table(
 *     name="`fos_user_user`",
 *     indexes={
 *          @ORM\Index(
 *              name="idx_search",
 *              columns={"firstName", "lastName"}
 *          )
 *     }
 * )
 * @Vich\Uploadable
 */
class User extends BaseUser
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
     * @ORM\Column(
     *     name="two_step_code",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $twoStepVerificationCode;

    /**
     * @ORM\Column(
     *     name="date_of_birth",
     *     type="datetime",
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $dateOfBirth;

    /**
     * @ORM\Column(
     *     name="avatar",
     *     type="string",
     *     length=250,
     *     options={"default": "tba.jpg"},
     *     nullable=true
     * )
     */
    protected $avatar;

    /**
     * @Assert\Image(
     *     mimeTypes={
     *          "image/gif",
     *          "image/png"
     *     },
     *     allowLandscape=false,
     *     allowPortrait=false
     * )
     * @Vich\UploadableField(
     *     mapping="user_avatar",
     *     fileNameProperty="avatar"
     * )
     */
    protected $avatarObject;

    /**
     * @ORM\Column(
     *     name="firstname",
     *     type="string",
     *     length=64,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $firstname;

    /**
     * @ORM\Column(
     *     name="lastname",
     *     type="string",
     *     length=64,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $lastname;


    /**
     * @ORM\Column(
     *     name="gender",
     *     type="string",
     *     length=1,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $gender = UserInterface::GENDER_UNKNOWN; // set the default to unknown

    /**
     * @ORM\Column(
     *     name="locale",
     *     type="string",
     *     length=8,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $locale;

    /**
     * @ORM\Column(
     *     name="timezone",
     *     type="string",
     *     length=64,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $timezone;

    /**
     * @ORM\Column(
     *     name="phone",
     *     type="string",
     *     length=64,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $phone;

    /**
     * @ORM\Column(
     *     name="token",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $token;


    /**
     * @ORM\Column(
     *     name="email_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $emailEnabled = false;

    /**
     * @ORM\Column(
     *     name="website",
     *     type="string",
     *     length=64,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $website;

    /**
     * @ORM\Column(
     *     name="website_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $websiteEnabled;

    /**
     * @ORM\Column(
     *     name="short_biography",
     *     type="string",
     *     length=512,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $shortBiography;

    /**
     * @ORM\Column(
     *     name="biography",
     *     type="text",
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $biography;

    /**
     * @ORM\Column(
     *     name="phone_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $phoneEnabled;

    /**
     * @ORM\Column(
     *     name="facebook",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $facebook;

    /**
     * @ORM\Column(
     *     name="facebook_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $facebookEnabled;

    /**
     * @ORM\Column(
     *     name="twitter",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $twitter;

    /**
     * @ORM\Column(
     *     name="twitter_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $twitterEnabled;

    /**
     * @ORM\Column(
     *     name="instagram",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $instagram;

    /**
     * @ORM\Column(
     *     name="instagram_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $instagramEnabled;

    /**
     * @ORM\Column(
     *     name="vimeo",
     *     type="string",
     *     length=100,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $vimeo;

    /**
     * @ORM\Column(
     *     name="vimeo_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $vimeoEnabled;

    /**
     * @ORM\Column(
     *     name="youtube",
     *     type="string",
     *     length=100,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $youtube;

    /**
     * @ORM\Column(
     *     name="youtube_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $youtubeEnabled;

    /**
     * @ORM\Column(
     *     name="linked_in",
     *     type="string",
     *     length=100,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $linkedIn;

    /**
     * @ORM\Column(
     *     name="linked_in_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $linkedInEnabled;

    /**
     * @ORM\Column(
     *     name="imdb",
     *     type="string",
     *     length=100,
     *     nullable=true,
     *     options={"default": null}
     * )
     */
    protected $imdb;

    /**
     * @ORM\Column(
     *     name="imdb_enabled",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $imdbEnabled;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\DocumentBundle\Entity\Document",
     *     mappedBy="users",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $documents;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="directors",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $directorProjects;


    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="actors",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $actorProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="writers",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $writerProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="authors",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $authorProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="associateProducers",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $associateProducerProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="lineProducers",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $lineProducerProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="creators",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $creatorProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="characters",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $characterProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="producers",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $producerProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="coProducers",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $coProducerProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="executiveProducers",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $executiveProducerProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="coExecutiveProducers",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $coExecutiveProducerProjects;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="collaborators",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $collaboratorProjects;

    /**
     * @ORM\OneToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\Video",
     *     mappedBy="user",
     *     cascade={"persist", "remove"},
     *     orphanRemoval=true,
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $videos;

    /**
     * @ORM\Column(
     *     name="claimed",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $claimed = false;

    /**
     * @ORM\Column(
     *     name="profile_enabled",
     *     type="boolean",
     *     options={"default": true}
     * )
     */
    protected $profileEnabled = true;

    /**
     * @ORM\Column(
     *     name="search_engine_visible",
     *     type="boolean",
     *     options={"default": true}
     * )
     */
    protected $searchEngineVisible = true;

    /**
     * @ORM\Column(
     *     name="created",
     *     type="datetime"
     * )
     * @Gedmo\Timestampable(
     *     on="create"
     * )
     */
    protected $createdAt;

    /**
     * @ORM\Column(
     *     name="updated",
     *     type="datetime"
     * )
     * @Gedmo\Timestampable(
     *     on="update"
     * )
     */
    protected $updatedAt;


    /**
     * @return string
     */
    public function __toString()
    {
        return (string) $this->username;
    }

    /**
     * User constructor.
     */
    public function __construct()
    {
        $this->directorProjects = new ArrayCollection();
        $this->actorProjects = new ArrayCollection();
        $this->writerProjects = new ArrayCollection();
        $this->authorProjects = new ArrayCollection();
        $this->associateProducerProjects = new ArrayCollection();
        $this->lineProducerProjects = new ArrayCollection();
        $this->creatorProjects = new ArrayCollection();
        $this->characterProjects = new ArrayCollection();
        $this->producerProjects = new ArrayCollection();
        $this->coProducerProjects = new ArrayCollection();
        $this->executiveProducerProjects = new ArrayCollection();
        $this->coExecutiveProducerProjects = new ArrayCollection();
        $this->collaboratorProjects = new ArrayCollection();
        $this->documents = new ArrayCollection();
        $this->videos = new ArrayCollection();

        $this->avatar = 'tba.jpg';

        parent::__construct();
    }

    /**
     * Get id
     *
     * @return int $id
     */
    public function getId()
    {
        return $this->id;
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
     * @return $this
     */
    public function setImdb($imdb)
    {
        $this->imdb = $imdb;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getVideos($enabled = true)
    {
        if (true === $enabled) {
            $criteria = Criteria::create()->where(Criteria::expr()->eq("enabled", $enabled));
            return $this->videos->matching($criteria);
        }

        return $this->videos;
    }

    /**
     * @param mixed $videos
     * @return $this
     */
    public function setVideos($videos)
    {
        if (0 < count($videos)) {
            foreach ($videos as $video) {
                $this->videos->add($video);
            }
        }

        return $this;
    }

    /**
     * @param Video $video
     * @return $this
     */
    public function addVideo(Video $video)
    {
        $video->setUser($this);

        if (false === $this->videos->contains($video)) {
            $this->videos->add($video);
        }

        return $this;
    }

    /**
     * @param Video $video
     * @return $this
     */
    public function removeVideo(Video $video)
    {
        if (true === $this->videos->contains($video)) {
            $this->videos->remove($video);
        }

        return $this;
    }

    /**
     * @return mixed
     */
    public function getDocuments()
    {
        return $this->documents;
    }

    /**
     * @param mixed $documents
     * @return $this
     */
    public function setDocuments($documents)
    {
        if (0 < count($documents)) {
            foreach ($documents as $document) {
                $this->documents->add($document);
            }
        }

        return $this;
    }

    /**
     * @param Document $document
     * @return $this
     */
    public function addDocument(Document $document)
    {
        //$document->addUser($this);

        if (false === $this->documents->contains($document)) {
            $this->documents->add($document);
        }

        return $this;
    }

    /**
     * @param Document $document
     * @return $this
     */
    public function removeDocument(Document $document)
    {
        if (true === $this->documents->contains($document)) {
            $this->documents->remove($document);
        }

        return $this;
    }

    /**
     * @return mixed
     */
    public function getProjects()
    {
        $projects = new ArrayCollection();

        if (false === is_null($this->producerProjects)) {
            if ($this->producerProjects->count() > 0) {
                foreach ($this->producerProjects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        if (false === is_null($this->directorProjects)) {
            if ($this->directorProjects->count() > 0) {
                foreach ($this->directorProjects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        if (false === is_null($this->writerProjects)) {
            if ($this->writerProjects->count() > 0) {
                foreach ($this->writerProjects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        if (false === is_null($this->actorProjects)) {
            if ($this->actorProjects->count() > 0) {
                foreach ($this->actorProjects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        if (false === is_null($this->collaboratorProjects)) {
            if ($this->collaboratorProjects->count() > 0) {
                foreach ($this->collaboratorProjects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        if (false === is_null($this->coProducerProjects)) {
            if ($this->coProducerProjects->count() > 0) {
                foreach ($this->coProducerProjects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        if (false === is_null($this->executiveProducerProjects)) {
            if ($this->executiveProducerProjects->count() > 0) {
                foreach ($this->executiveProducerProjects as $project) {
                    if (false === $projects->contains($project) && $project->getEnabled() === true) {
                        $projects->add($project);
                    }
                }
            }
        }

        if (false === is_null($this->coExecutiveProducerProjects)) {
            if ($this->coExecutiveProducerProjects->count() > 0) {
                foreach ($this->coExecutiveProducerProjects as $project) {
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
     * @param mixed $directorProjects
     * @return $this
     */
    public function setDirectorProjects($directorProjects)
    {
        if (0 < count($directorProjects)) {
            foreach ($directorProjects as $directorProject) {
                $this->directorProjects->add($directorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $directorProject
     * @return $this
     */
    public function addDirectorProject(Project $directorProject)
    {
        if (null === $this->directorProjects) {
            $this->directorProjects[] = $directorProject;
        } else {
            if (false === $this->directorProjects->contains($directorProject)) {
                $this->directorProjects->add($directorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $directorProject
     */
    public function removeDirectorProject(Project $directorProject)
    {
        if (true === $this->directorProjects->contains($directorProject)) {
            $this->directorProjects->remove($directorProject);
        }
    }

    /**
     * @return mixed
     */
    public function getDirectorProjects()
    {
        return $this->directorProjects;
    }

    /**
     * @return mixed
     */
    public function getActorProjects()
    {
        return $this->actorProjects;
    }

    /**
     * @param mixed $actorProjects
     * @return $this
     */
    public function setActorProjects($actorProjects)
    {
        if (0 < count($actorProjects)) {
            foreach ($actorProjects as $actorProject) {
                $this->actorProjects->add($actorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $actorProject
     * @return $this
     */
    public function addActorProject(Project $actorProject)
    {
        if (null === $this->actorProjects) {
            $this->actorProjects[] = $actorProject;
        } else {
            if (false === $this->actorProjects->contains($actorProject)) {
                $this->actorProjects->add($actorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $actorProject
     */
    public function removeActorProject(Project $actorProject)
    {
        if (true === $this->actorProjects->contains($actorProject)) {
            $this->actorProjects->remove($actorProject);
        }
    }

    /**
     * @return mixed
     */
    public function getWriterProjects()
    {
        return $this->writerProjects;
    }

    /**
     * @param mixed $writerProjects
     * @return $this
     */
    public function setWriterProjects($writerProjects)
    {
        if (0 < count($writerProjects)) {
            foreach ($writerProjects as $writerProject) {
                $this->writerProjects->add($writerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $writerProject
     * @return $this
     */
    public function addWriterProject(Project $writerProject)
    {
        if (null === $this->writerProjects) {
            $this->writerProjects[] = $writerProject;
        } else {
            if (false === $this->writerProjects->contains($writerProject)) {
                $this->writerProjects->add($writerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $writerProject
     */
    public function removeWriterProject(Project $writerProject)
    {
        if (true === $this->writerProjects->contains($writerProject)) {
            $this->writerProjects->remove($writerProject);
        }
    }

    /**
     * @return mixed
     */
    public function getAuthorProjects()
    {
        return $this->authorProjects;
    }

    /**
     * @param mixed $authorProjects
     * @return $this
     */
    public function setAuthorProjects($authorProjects)
    {
        if (0 < count($authorProjects)) {
            foreach ($authorProjects as $authorProject) {
                $this->authorProjects->add($authorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $authorProject
     * @return $this
     */
    public function addAuthorProject(Project $authorProject)
    {
        if (null === $this->authorProjects) {
            $this->authorProjects[] = $authorProject;
        } else {
            if (false === $this->authorProjects->contains($authorProject)) {
                $this->authorProjects->add($authorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $authorProject
     */
    public function removeAuthorProject(Project $authorProject)
    {
        if (true === $this->authorProjects->contains($authorProject)) {
            $this->authorProjects->remove($authorProject);
        }
    }















    /**
     * @return mixed
     */
    public function getAssociateProducerProjects()
    {
        return $this->associateProducerProjects;
    }

    /**
     * @param mixed $associateProducerProjects
     * @return $this
     */
    public function setAssociateProducerProjects($associateProducerProjects)
    {
        if (0 < count($associateProducerProjects)) {
            foreach ($associateProducerProjects as $associateProducerProject) {
                $this->associateProducerProjects->add($associateProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $associateProducerProject
     * @return $this
     */
    public function addAssociateProducerProject(Project $associateProducerProject)
    {
        if (null === $this->associateProducerProjects) {
            $this->associateProducerProjects[] = $associateProducerProject;
        } else {
            if (false === $this->associateProducerProjects->contains($associateProducerProject)) {
                $this->associateProducerProjects->add($associateProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $associateProducerProject
     */
    public function removeAssociateProducerProject(Project $associateProducerProject)
    {
        if (true === $this->associateProducerProjects->contains($associateProducerProject)) {
            $this->associateProducerProjects->remove($associateProducerProject);
        }
    }












    /**
     * @return mixed
     */
    public function getLineProducerProjects()
    {
        return $this->lineProducerProjects;
    }

    /**
     * @param mixed $lineProducerProjects
     * @return $this
     */
    public function setLineProducerProjects($lineProducerProjects)
    {
        if (0 < count($lineProducerProjects)) {
            foreach ($lineProducerProjects as $lineProducerProject) {
                $this->lineProducerProjects->add($lineProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $lineProducerProject
     * @return $this
     */
    public function addLineProducerProject(Project $lineProducerProject)
    {
        if (null === $this->lineProducerProjects) {
            $this->lineProducerProjects[] = $lineProducerProject;
        } else {
            if (false === $this->lineProducerProjects->contains($lineProducerProject)) {
                $this->lineProducerProjects->add($lineProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $lineProducerProject
     */
    public function removeLineProducerProject(Project $lineProducerProject)
    {
        if (true === $this->lineProducerProjects->contains($lineProducerProject)) {
            $this->lineProducerProjects->remove($lineProducerProject);
        }
    }
















    /**
     * @return mixed
     */
    public function getCreatorProjects()
    {
        return $this->creatorProjects;
    }

    /**
     * @param mixed $creatorProjects
     * @return $this
     */
    public function setCreatorProjects($creatorProjects)
    {
        if (0 < count($creatorProjects)) {
            foreach ($creatorProjects as $creatorProject) {
                $this->creatorProjects->add($creatorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $creatorProject
     * @return $this
     */
    public function addCreatorProject(Project $creatorProject)
    {
        if (null === $this->creatorProjects) {
            $this->creatorProjects[] = $creatorProject;
        } else {
            if (false === $this->creatorProjects->contains($creatorProject)) {
                $this->creatorProjects->add($creatorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $creatorProject
     */
    public function removeCreatorProject(Project $creatorProject)
    {
        if (true === $this->creatorProjects->contains($creatorProject)) {
            $this->creatorProjects->remove($creatorProject);
        }
    }












    /**
     * @return mixed
     */
    public function getCharacterProjects()
    {
        return $this->characterProjects;
    }

    /**
     * @param mixed $characterProjects
     * @return $this
     */
    public function setCharacterProjects($characterProjects)
    {
        if (0 < count($characterProjects)) {
            foreach ($characterProjects as $characterProject) {
                $this->characterProjects->add($characterProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $characterProject
     * @return $this
     */
    public function addCharacterProject(Project $characterProject)
    {
        if (null === $this->characterProjects) {
            $this->characterProjects[] = $characterProject;
        } else {
            if (false === $this->characterProjects->contains($characterProject)) {
                $this->characterProjects->add($characterProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $characterProject
     */
    public function removeCharacterProject(Project $characterProject)
    {
        if (true === $this->characterProjects->contains($characterProject)) {
            $this->characterProjects->remove($characterProject);
        }
    }













    /**
     * @return mixed
     */
    public function getProducerProjects()
    {
        return $this->producerProjects;
    }

    /**
     * @param mixed $producerProjects
     * @return $this
     */
    public function setProducerProjects($producerProjects)
    {
        if (0 < count($producerProjects)) {
            foreach ($producerProjects as $producerProject) {
                $this->producerProjects->add($producerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $producerProject
     * @return $this
     */
    public function addProducerProject(Project $producerProject)
    {
        if (null === $this->producerProjects) {
            $this->producerProjects[] = $producerProject;
        } else {
            if (false === $this->producerProjects->contains($producerProject)) {
                $this->producerProjects->add($producerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $producerProject
     */
    public function removeProducerProject(Project $producerProject)
    {
        if (true === $this->producerProjects->contains($producerProject)) {
            $this->producerProjects->remove($producerProject);
        }
    }

    /**
     * @return mixed
     */
    public function getCollaboratorProjects()
    {
        return $this->collaboratorProjects;
    }

    /**
     * @param mixed $collaboratorProjects
     * @return $this
     */
    public function setCollaboratorProjects($collaboratorProjects)
    {
        if (0 < count($collaboratorProjects)) {
            foreach ($collaboratorProjects as $collaboratorProject) {
                $this->collaboratorProjects->add($collaboratorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $collaboratorProject
     * @return $this
     */
    public function addCollaboratorProject(Project $collaboratorProject)
    {
        if (null === $this->collaboratorProjects) {
            $this->collaboratorProjects[] = $collaboratorProject;
        } else {
            if (false === $this->collaboratorProjects->contains($collaboratorProject)) {
                $this->collaboratorProjects->add($collaboratorProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $collaboratorProject
     */
    public function removeCollaboratorProject(Project $collaboratorProject)
    {
        if (true === $this->collaboratorProjects->contains($collaboratorProject)) {
            $this->collaboratorProjects->remove($collaboratorProject);
        }
    }

    /**
     * @return mixed
     */
    public function getEmailEnabled()
    {
        return $this->emailEnabled;
    }

    /**
     * @param mixed $emailEnabled
     */
    public function setEmailEnabled($emailEnabled)
    {
        $this->emailEnabled = $emailEnabled;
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
    public function getWebsiteEnabled()
    {
        return $this->websiteEnabled;
    }

    /**
     * @param mixed $websiteEnabled
     */
    public function setWebsiteEnabled($websiteEnabled)
    {
        $this->websiteEnabled = $websiteEnabled;
    }

    /**
     * @return mixed
     */
    public function getShortBiography()
    {
        return $this->shortBiography;
    }

    /**
     * @param mixed $shortBiography
     */
    public function setShortBiography($shortBiography)
    {
        $this->shortBiography = $shortBiography;
    }

    /**
     * @return mixed
     */
    public function getBiography()
    {
        return $this->biography;
    }

    /**
     * @param mixed $biography
     */
    public function setBiography($biography)
    {
        $this->biography = $biography;
    }

    /**
     * @return mixed
     */
    public function getPhone()
    {
        return $this->phone;
    }

    /**
     * @param mixed $phone
     */
    public function setPhone($phone)
    {
        $this->phone = $phone;
    }

    /**
     * @return mixed
     */
    public function getPhoneEnabled()
    {
        return $this->phoneEnabled;
    }

    /**
     * @param mixed $phoneEnabled
     */
    public function setPhoneEnabled($phoneEnabled)
    {
        $this->phoneEnabled = $phoneEnabled;
    }

    /**
     * @return mixed
     */
    public function getFacebook()
    {
        return $this->facebook;
    }

    /**
     * @param mixed $facebook
     */
    public function setFacebook($facebook)
    {
        $this->facebook = $facebook;
    }

    /**
     * @return mixed
     */
    public function getFacebookEnabled()
    {
        return $this->facebookEnabled;
    }

    /**
     * @param mixed $facebookEnabled
     */
    public function setFacebookEnabled($facebookEnabled)
    {
        $this->facebookEnabled = $facebookEnabled;
    }

    /**
     * @return mixed
     */
    public function getTwitter()
    {
        return $this->twitter;
    }

    /**
     * @param mixed $twitter
     */
    public function setTwitter($twitter)
    {
        $this->twitter = $twitter;
    }

    /**
     * @return mixed
     */
    public function getTwitterEnabled()
    {
        return $this->twitterEnabled;
    }

    /**
     * @param mixed $twitterEnabled
     */
    public function setTwitterEnabled($twitterEnabled)
    {
        $this->twitterEnabled = $twitterEnabled;
    }

    /**
     * @return mixed
     */
    public function getInstagram()
    {
        return $this->instagram;
    }

    /**
     * @param mixed $instagram
     */
    public function setInstagram($instagram)
    {
        $this->instagram = $instagram;
    }

    /**
     * @return mixed
     */
    public function getInstagramEnabled()
    {
        return $this->instagramEnabled;
    }

    /**
     * @param mixed $instagramEnabled
     */
    public function setInstagramEnabled($instagramEnabled)
    {
        $this->instagramEnabled = $instagramEnabled;
    }

    /**
     * @return mixed
     */
    public function getVimeo()
    {
        return $this->vimeo;
    }

    /**
     * @param mixed $vimeo
     */
    public function setVimeo($vimeo)
    {
        $this->vimeo = $vimeo;
    }

    /**
     * @return mixed
     */
    public function getVimeoEnabled()
    {
        return $this->vimeoEnabled;
    }

    /**
     * @param mixed $vimeoEnabled
     */
    public function setVimeoEnabled($vimeoEnabled)
    {
        $this->vimeoEnabled = $vimeoEnabled;
    }

    /**
     * @return mixed
     */
    public function getYoutube()
    {
        return $this->youtube;
    }

    /**
     * @param mixed $youtube
     */
    public function setYoutube($youtube)
    {
        $this->youtube = $youtube;
    }

    /**
     * @return mixed
     */
    public function getYoutubeEnabled()
    {
        return $this->youtubeEnabled;
    }

    /**
     * @param mixed $youtubeEnabled
     */
    public function setYoutubeEnabled($youtubeEnabled)
    {
        $this->youtubeEnabled = $youtubeEnabled;
    }

    /**
     * @return mixed
     */
    public function getLinkedIn()
    {
        return $this->linkedIn;
    }

    /**
     * @param mixed $linkedIn
     */
    public function setLinkedIn($linkedIn)
    {
        $this->linkedIn = $linkedIn;
    }

    /**
     * @return mixed
     */
    public function getLinkedInEnabled()
    {
        return $this->linkedInEnabled;
    }

    /**
     * @param mixed $linkedInEnabled
     */
    public function setLinkedInEnabled($linkedInEnabled)
    {
        $this->linkedInEnabled = $linkedInEnabled;
    }

    /**
     * @return mixed
     */
    public function getImdbEnabled()
    {
        return $this->imdbEnabled;
    }

    /**
     * @param mixed $imdbEnabled
     */
    public function setImdbEnabled($imdbEnabled)
    {
        $this->imdbEnabled = $imdbEnabled;
    }

    /**
     * @return mixed
     */
    public function getTwoStepVerificationCode()
    {
        return $this->twoStepVerificationCode;
    }

    /**
     * @param mixed $twoStepVerificationCode
     */
    public function setTwoStepVerificationCode($twoStepVerificationCode)
    {
        $this->twoStepVerificationCode = $twoStepVerificationCode;
    }

    /**
     * @return mixed
     */
    public function getDateOfBirth()
    {
        return $this->dateOfBirth;
    }

    /**
     * @param mixed $dateOfBirth
     */
    public function setDateOfBirth($dateOfBirth)
    {
        $this->dateOfBirth = $dateOfBirth;
    }

    /**
     * @return mixed
     */
    public function getFirstname()
    {
        return $this->firstname;
    }

    /**
     * @param mixed $firstname
     */
    public function setFirstname($firstname)
    {
        $this->firstname = $firstname;
    }

    /**
     * @return mixed
     */
    public function getLastname()
    {
        return $this->lastname;
    }

    /**
     * @param mixed $lastname
     */
    public function setLastname($lastname)
    {
        $this->lastname = $lastname;
    }

    /**
     * @return mixed
     */
    public function getGender()
    {
        return $this->gender;
    }

    /**
     * @param mixed $gender
     */
    public function setGender($gender)
    {
        $this->gender = $gender;
    }

    /**
     * @return mixed
     */
    public function getLocale()
    {
        return $this->locale;
    }

    /**
     * @param mixed $locale
     */
    public function setLocale($locale)
    {
        $this->locale = $locale;
    }

    /**
     * @return mixed
     */
    public function getTimezone()
    {
        return $this->timezone;
    }

    /**
     * @param mixed $timezone
     */
    public function setTimezone($timezone)
    {
        $this->timezone = $timezone;
    }

    /**
     * @return mixed
     */
    public function getToken()
    {
        return $this->token;
    }

    /**
     * @param mixed $token
     */
    public function setToken($token)
    {
        $this->token = $token;
    }

    /**
     * @return mixed
     */
    public function getAvatar()
    {
        return $this->avatar;
    }

    /**
     * @param mixed $avatar
     */
    public function setAvatar($avatar)
    {
        $this->avatar = $avatar;
    }

    /**
     * @return mixed
     */
    public function getAvatarObject()
    {
        return $this->avatarObject;
    }

    /**
     * @param mixed $avatarObject
     */
    public function setAvatarObject($avatarObject)
    {
        $this->avatarObject = $avatarObject;

        if ($avatarObject) {
            $this->updatedAt = new \DateTime('now');
        }
    }

    /**
     * @return mixed
     */
    public function getClaimed()
    {
        return $this->claimed;
    }

    /**
     * @param mixed $claimed
     */
    public function setClaimed($claimed)
    {
        $this->claimed = $claimed;
    }

    /**
     * @return mixed
     */
    public function getProfileEnabled()
    {
        return $this->profileEnabled;
    }

    /**
     * @param mixed $profileEnabled
     */
    public function setProfileEnabled($profileEnabled)
    {
        $this->profileEnabled = $profileEnabled;
    }



    /**
     * @return mixed
     */
    public function getCoProducerProjects()
    {
        return $this->coProducerProjects;
    }

    /**
     * @param mixed $coProducerProjects
     * @return $this
     */
    public function setCoProducerProjects($coProducerProjects)
    {
        if (0 < count($coProducerProjects)) {
            foreach ($coProducerProjects as $coProducerProject) {
                $this->coProducerProjects->add($coProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $producerProject
     * @return $this
     */
    public function addCoProducerProject(Project $coProducerProject)
    {
        if (null === $this->coProducerProjects) {
            $this->coProducerProjects[] = $coProducerProject;
        } else {
            if (false === $this->coProducerProjects->contains($coProducerProject)) {
                $this->coProducerProjects->add($coProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $coProducerProject
     */
    public function removeCoProducerProject(Project $coProducerProject)
    {
        if (true === $this->coProducerProjects->contains($coProducerProject)) {
            $this->coProducerProjects->remove($coProducerProject);
        }
    }



    /**
     * @return mixed
     */
    public function getExecutiveProducerProjects()
    {
        return $this->executiveProducerProjects;
    }

    /**
     * @param mixed $executiveProducerProjects
     * @return $this
     */
    public function setExecutiveProducerProjects($executiveProducerProjects)
    {
        if (0 < count($executiveProducerProjects)) {
            foreach ($executiveProducerProjects as $executiveProducerProject) {
                $this->executiveProducerProjects->add($executiveProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $executiveProject
     * @return $this
     */
    public function addExecutiveProducerProject(Project $executiveProducerProject)
    {
        if (null === $this->executiveProducerProjects) {
            $this->executiveProducerProjects[] = $executiveProducerProject;
        } else {
            if (false === $this->executiveProducerProjects->contains($executiveProducerProject)) {
                $this->executiveProducerProjects->add($executiveProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $executiveProducerProject
     */
    public function removeExecutiveProducerProject(Project $executiveProducerProject)
    {
        if (true === $this->executiveProducerProjects->contains($executiveProducerProject)) {
            $this->executiveProducerProjects->remove($executiveProducerProject);
        }
    }



    /**
     * @return mixed
     */
    public function getCoExecutiveProducerProjects()
    {
        return $this->coExecutiveProducerProjects;
    }

    /**
     * @param mixed $coExecutiveProducerProjects
     * @return $this
     */
    public function setCoExecutiveProducerProjects($coExecutiveProducerProjects)
    {
        if (0 < count($coExecutiveProducerProjects)) {
            foreach ($coExecutiveProducerProjects as $coExecutiveProducerProject) {
                $this->coExecutiveProducerProjects->add($coExecutiveProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $coExecutiveProducerProject
     * @return $this
     */
    public function addCoExecutiveProducerProject(Project $coExecutiveProducerProject)
    {
        if (null === $this->coExecutiveProducerProjects) {
            $this->coExecutiveProducerProjects[] = $coExecutiveProducerProject;
        } else {
            if (false === $this->coExecutiveProducerProjects->contains($coExecutiveProducerProject)) {
                $this->coExecutiveProducerProjects->add($coExecutiveProducerProject);
            }
        }

        return $this;
    }

    /**
     * @param Project $coExecutiveProducerProject
     */
    public function removeCoExecutiveProducerProject(Project $coExecutiveProducerProject)
    {
        if (true === $this->coExecutiveProducerProjects->contains($coExecutiveProducerProject)) {
            $this->coExecutiveProducerProjects->remove($coExecutiveProducerProject);
        }
    }

    /**
     * @return mixed
     */
    public function getSearchEngineVisible()
    {
        return $this->searchEngineVisible;
    }

    /**
     * @param mixed $searchEngineVisible
     */
    public function setSearchEngineVisible($searchEngineVisible)
    {
        $this->searchEngineVisible = $searchEngineVisible;
    }
}
