<?php
namespace MatutinoFilms\ProjectBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use MatutinoFilms\SiteBundle\Entity\Site;
use MatutinoFilms\UserBundle\Entity\User;
use MatutinoFilms\UserBundle\Model\UserOrderModel;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @ORM\Entity(
 *     repositoryClass="MatutinoFilms\ProjectBundle\Repository\ProjectRepository"
 * )
 * @ORM\Table(
 *     name="`project`",
 *     indexes={
 *         @ORM\Index(name="find_enabled", columns={"enabled"}),
 *         @ORM\Index(name="idx_search", columns={"title"})
 *     }
 * )
 * @Vich\Uploadable
 */
class Project
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @Gedmo\Slug(
     *     fields={"title"},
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
     *     name="`title`",
     *     type="string",
     *     length=150
     * )
     */
    protected $title;

    /**
     * @ORM\Column(
     *     name="`sub_title`",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $subTitle;

    /**
     * @ORM\Column(
     *     name="`log_line`",
     *     type="text"
     * )
     */
    protected $logLine;

    /**
     * @ORM\Column(
     *     name="`microsite_enabled`",
     *     type="boolean",
     *     options={"default": false}
     * )
     */
    protected $micrositeEnabled;

    /**
     * @ORM\Column(
     *     name="`microsite_template`",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $micrositeTemplate;

    /**
     * @Assert\File(mimeTypes={
     *     "text/plain",
     *     "text/html",
     *     "application/octet-stream"
     * })
     * @Vich\UploadableField(
     *     mapping="project_microsite_template",
     *     fileNameProperty="microsite_template"
     * )
     */
    protected $micrositeTemplateObject;

    /**
     * @ORM\Column(
     *     name="`microsite_style`",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $micrositeStyle;

    /**
     * @Assert\File(mimeTypes={
     *     "text/plain",
     *     "text/css",
     *     "application/octet-stream"
     * })
     * @Vich\UploadableField (
     *     mapping="project_microsite_style",
     *     fileNameProperty="microsite_style"
     * )
     */
    protected $micrositeStyleObject;

    /**
     * @ORM\Column(
     *     name="`microsite_script`",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $micrositeScript;

    /**
     * @Assert\File(mimeTypes={
     *     "text/plain",
     *     "text/javascript",
     *     "application/octet-stream"
     * })
     * @Vich\UploadableField(
     *     mapping="project_microsite_script",
     *     fileNameProperty="microsite_script"
     * )
     */
    protected $micrositeScriptObject;

    /**
     * @ORM\Column(
     *     name="`microsite_background`",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $micrositeBackground;

    /**
     * @Assert\File(mimeTypes={
     *     "image/jpeg",
     *     "image/png"
     * })
     * @Vich\UploadableField(
     *     mapping="project_microsite_background",
     *     fileNameProperty="microsite_background"
     * )
     */
    protected $micrositeBackgroundObject;

    /**
     * @ORM\Column(
     *     name="`synopsis`",
     *     type="text"
     * )
     */
    protected $synopsis;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\ProjectAudience",
     *     inversedBy="projects",
     *     cascade={"persist"},
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_audiences"
     * )
     */
    protected $audiences;

    /**
     * @ORM\ManyToOne(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\ProjectFormat",
     *     cascade={"persist"},
     *     fetch="EAGER"
     * )
     * @ORM\JoinColumn(
     *     name="`format_id`",
     *     referencedColumnName="id"
     * )
     */
    protected $format;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\ProjectGenre",
     *     inversedBy="projects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_genres"
     * )
     */
    protected $genres;

    /**
     * @ORM\ManyToOne(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\ProjectRating",
     *     cascade={"persist"},
     *     fetch="EAGER"
     * )
     * @ORM\JoinColumn(
     *     name="`rating_id`",
     *     referencedColumnName="id"
     * )
     */
    protected $rating;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="directorProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_directors"
     * )
     */
    protected $directors;

    /**
     * @ORM\Column(
     *      name="director_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $directorOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="director_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $directorEnabled = true;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="producerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_producers"
     * )
     */
    protected $producers;

    /**
     * @ORM\Column(
     *     name="producer_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $producerOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="producer_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $producerEnabled = true;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="actorProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_actors",
     * )
     */
    protected $actors;


    /**
     * @ORM\OneToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\ProjectActor",
     *     mappedBy="project",
     *     cascade={"persist", "remove"},
     *     orphanRemoval=TRUE
     * )
     */
    protected $actors2;

    public function getActors2()
    {
        return $this->actors2->toArray();
    }

    public function addActors2(ProjectActor $projectActor)
    {
        if (!$this->actors2->contains($projectActor)) {
            $this->actors2->add($projectActor);
            $projectActor->setProject($this);
        }

        return $this;
    }

    public function removeActors2(ProjectActor $projectActor)
    {
        if ($this->actors2->contains($projectActor)) {
            $this->actors2->removeElement($projectActor);
            $projectActor->setProject(null);
        }

        return $this;
    }

    /**
     * @ORM\Column(
     *     name="actor_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $actorOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="actor_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $actorEnabled = true;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="writerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_writers"
     * )
     */
    protected $writers;



    /**
     * @ORM\Column(
     *     name="writer_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $writerOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="writer_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $writerEnabled = true;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="producerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_collaborators"
     * )
     */
    protected $collaborators;

    /**
     * @ORM\Column(
     *     name="collaborator_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $collaboratorOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="collaborator_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $collaboratorEnabled = true;

    /**
     * @ORM\ManyToOne(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\ProjectStatus",
     *     cascade={"persist"},
     *     fetch="EAGER"
     * )
     * @ORM\JoinColumn(
     *     name="`status_id`",
     *     referencedColumnName="`id`"
     * )
     */
    protected $status;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\SiteBundle\Entity\Site",
     *     inversedBy="projects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_sites"
     * )
     */
    protected $sites;

    /**
     * @ORM\Column(
     *     name="`poster`",
     *     type="string",
     *     length=250
     * )
     */
    protected $poster;

    /**
     * @Assert\File(mimeTypes={
     *     "image/jpeg",
     *     "image/jpg",
     *     "image/png"
     * })
     * @Vich\UploadableField(
     *     mapping="project_poster",
     *     fileNameProperty="poster"
     * )
     */
    protected $posterImage;

    /**
     * @ORM\Column(
     *     name="`video_placeholder`",
     *     type="string",
     *     length=250,
     *     nullable=true
     * )
     */
    protected $videoPlaceholder;

    /**
     * @Assert\File(mimeTypes={
     *     "image/jpeg",
     *     "image/jpg",
     *     "image/png"
     * })
     * @Vich\UploadableField(
     *     mapping="project_placeholder",
     *     fileNameProperty="video_placeholder"
     * )
     */
    protected $videoPlaceholderImage;

    /**
     * @ORM\Column(
     *     name="`video_type`",
     *     type="string",
     *     length=250,
     *     nullable=true
     * )
     */
    protected $videoType;

    /**
     * @ORM\Column(
     *     name="`code`",
     *     type="string",
     *     length=250,
     *     nullable=true
     * )
     */
    protected $code;

    /**
     * @ORM\OneToMany(
     *     targetEntity="MatutinoFilms\DocumentBundle\Entity\Document",
     *     mappedBy="project",
     *     cascade={"persist"}
     * )
     */
    protected $documents;

    /**
     * @ORM\Column(
     *     name="`feature`",
     *     type="boolean",
     *     options={"default": false},
     *     nullable=true
     * )
     */
    protected $feature = false;

    /**
     * @ORM\Column(
     *     name="meta_keywords",
     *     type="string",
     *     length=100,
     *     nullable=true
     * )
     */
    protected $metaKeywords;

    /**
     * @return mixed
     */
    public function getMetaKeywords()
    {
        return $this->metaKeywords;
    }

    /**
     * @param mixed $metaKeywords
     */
    public function setMetaKeywords($metaKeywords)
    {
        $this->metaKeywords = $metaKeywords;
    }

    /**
     * @return mixed
     */
    public function getMetaDescription()
    {
        return $this->metaDescription;
    }

    /**
     * @param mixed $metaDescription
     */
    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription = $metaDescription;
    }

    /**
     * @return mixed
     */
    public function getMetaRobots()
    {
        return $this->metaRobots;
    }

    /**
     * @param mixed $metaRobots
     */
    public function setMetaRobots($metaRobots)
    {
        $this->metaRobots = $metaRobots;
    }

    /**
     * @ORM\Column(
     *     name="meta_description",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $metaDescription;

    /**
     * @ORM\Column(
     *     name="meta_robots",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $metaRobots;

    /**
     * @Gedmo\SortablePosition
     * @ORM\Column(
     *     name="position",
     *     type="integer"
     * )
     */
    protected $position;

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
     *     name="archived",
     *     type="boolean",
     *     options={"default": false},
     *     nullable=true
     * )
     */
    protected $archived = false;

    /**
     * @ORM\Column(
     *     name="`private`",
     *     type="boolean",
     *     options={"default": false},
     *     nullable=true
     * )
     */
    protected $private = false;

    /**
     * @ORM\Column(
     *     name="`release_date`",
     *     type="datetime",
     *     nullable=true,
     *     options={"default": NULL}
     * )
     */
    protected $releaseDate;

    /**
     * @ORM\Column(
     *     name="`imdb`",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $imdb;

    /**
     * @ORM\Column(
     *     name="`imdb_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $imdbEnabled = true;

    /**
     * @ORM\Column(
     *     name="website",
     *     type="string",
     *     length=512,
     *     nullable=true
     * )
     */
    protected $website;

    /**
     * @ORM\Column(
     *     name="website_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $websiteEnabled = true;

    /**
     * @ORM\Column(
     *     name="`updated`",
     *     type="datetime"
     * )
     * @Gedmo\Timestampable(on="update")
     */
    protected $updated;

    /**
     * @ORM\Column(
     *     name="`created`",
     *     type="datetime"
     * )
     * @Gedmo\Timestampable(on="create")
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
     * Project constructor.
     */
    public function __construct() {
        $this->audiences = new ArrayCollection();
        $this->genres = new ArrayCollection();
        $this->directors = new ArrayCollection();
        $this->actors = new ArrayCollection();
        $this->actors2 = new ArrayCollection();
        $this->writers = new ArrayCollection();
        $this->producers = new ArrayCollection();
        $this->collaborators = new ArrayCollection();
        $this->documents = new ArrayCollection();
        $this->sites = new ArrayCollection();
    }

    /**
     * @param $type
     * @return array
     */
    public function getDetailIds($type)
    {
        $array = [];

        switch($type)
        {
            case 'audience':
                if ($this->audiences->count() == 0) {
                    $array[] = 0;
                } else {
                    foreach ($this->audiences as $child) {
                        $array[] = $child->getId();
                    }
                }
                break;
            case 'format':
                if (null !== $this->format) {
                    $array[] = $this->format->getId();
                } else {
                    $array[] = 0;
                }
                break;
            case 'genre':
                if ($this->genres->count() == 0) {
                    $array[] = 0;
                } else {
                    foreach ($this->genres as $child) {
                        $array[] = $child->getId();
                    }
                }
                break;
            case 'rating':
                if (null !==  $this->rating) {
                    $array[] = $this->rating->getId();
                } else {
                    $array[] = 0;
                }
                break;
            case 'status':
                //dump($this->title, $this->status);
                if (null !==  $this->status) {
                    $array[] = $this->status->getId();
                } else {
                    $array[] = 0;
                }
                break;
        }

        return $array;
    }

    public function toggleFeature()
    {
        $this->feature = !$this->feature;

        return $this;
    }

    public function togglePrivate()
    {
        $this->private = !$this->private;

        return $this;
    }

    public function toggleEnabled()
    {
        $this->enabled = !$this->enabled;

        return $this;
    }

    public function toggleActive()
    {
        $this->active = !$this->active;

        return $this;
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
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param mixed $title
     */
    public function setTitle($title)
    {
        $this->title = $title;
    }

    /**
     * @return mixed
     */
    public function getSubTitle()
    {
        return $this->subTitle;
    }

    /**
     * @param mixed $subTitle
     */
    public function setSubTitle($subTitle)
    {
        $this->subTitle = $subTitle;
    }

    /**
     * @return mixed
     */
    public function getSynopsis()
    {
        return $this->synopsis;
    }

    /**
     * @param mixed $synopsis
     */
    public function setSynopsis($synopsis)
    {
        $this->synopsis = $synopsis;
    }

    /**
     * @return mixed
     */
    public function getFormat()
    {
        return $this->format;
    }

    /**
     * @param mixed $format
     */
    public function setFormat($format)
    {
        $this->format = $format;
    }

    /**
     * @return mixed
     */
    public function getRating()
    {
        return $this->rating;
    }

    /**
     * @param mixed $rating
     */
    public function setRating($rating)
    {
        $this->rating = $rating;
    }

    /**
     * @return mixed
     */
    public function getPoster()
    {
        return $this->poster;
    }

    /**
     * @param mixed $poster
     */
    public function setPoster($poster)
    {
        $this->poster = $poster;
    }

    /**
     * @return File
     */
    public function getPosterImage()
    {
        return $this->posterImage;
    }

    /**
     * @param File $posterImage
     */
    public function setPosterImage(File $posterImage = null)
    {
        $this->posterImage = $posterImage;

        if ($posterImage) {
            $this->updated = new \DateTime('now');
        }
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
    public function getVideoPlaceholder()
    {
        return $this->videoPlaceholder;
    }

    /**
     * @param mixed $videoPlaceholder
     */
    public function setVideoPlaceholder($videoPlaceholder)
    {
        $this->videoPlaceholder = $videoPlaceholder;
    }

    /**
     * @return mixed
     */
    public function getVideoPlaceholderImage()
    {
        return $this->videoPlaceholderImage;
    }

    /**
     * @param File $videoPlaceholderImage
     */
    public function setVideoPlaceholderImage(File $videoPlaceholderImage)
    {
        $this->videoPlaceholderImage = $videoPlaceholderImage;

        if ($videoPlaceholderImage) {
            $this->updated = new \DateTime('now');
        }
    }


    /**
     * @return mixed
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param mixed $status
     */
    public function setStatus($status)
    {
        $this->status = $status;
    }

    /**
     * @return mixed
     */
    public function getFeature()
    {
        return $this->feature;
    }

    /**
     * @param mixed $feature
     */
    public function setFeature($feature)
    {
        $this->feature = $feature;
    }

    /**
     * @return mixed
     */
    public function getPosition()
    {
        return $this->position;
    }

    /**
     * @param mixed $position
     */
    public function setPosition($position)
    {
        $this->position = $position;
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
    public function getVideoType()
    {
        return $this->videoType;
    }

    /**
     * @param mixed $videoType
     */
    public function setVideoType($videoType)
    {
        $this->videoType = $videoType;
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
    public function getDocuments()
    {
        return $this->documents;
    }

    /**
     * @param mixed $documents
     */
    public function setDocuments($documents)
    {
        $this->documents = $documents;
    }


    /**
     * @return mixed
     */
    public function getAudiences()
    {
        return $this->audiences;
    }

    /**
     * @param mixed $audiences
     * @return $this
     */
    public function setAudiences($audiences)
    {
        if (0 < count($audiences)) {
            foreach ($audiences as $audience) {
                $this->audiences->add($audience);
            }
        }

        return $this;
    }

    /**
     * @param ProjectAudience $audience
     * @return $this
     */
    public function addAudience(ProjectAudience $audience)
    {
        $audience->addProject($this);

        if (false === $this->audiences->contains($audience)) {
            $this->audiences->add($audience);
        }

        return $this;
    }

    /**
     * @param ProjectAudience $audience
     */
    public function removeAudience(ProjectAudience $audience)
    {
        if (true === $this->audiences->contains($audience)) {
            $this->audiences->removeElement($audience);
        }
    }

    /**
     * @return mixed
     */
    public function getGenres()
    {
        return $this->genres;
    }

    /**
     * @param mixed $genres
     * @return $this
     */
    public function setGenres($genres)
    {
        if (0 < count($genres)) {
            foreach ($genres as $genre) {
                $this->genres->add($genre);
            }
        }

        return $this;
    }

    /**
     * @param ProjectGenre $genre
     * @return $this
     */
    public function addGenre(ProjectGenre $genre)
    {
        $genre->addProject($this);

        if (false === $this->genres->contains($genre)) {
            $this->genres->add($genre);
        }

        return $this;
    }

    /**
     * @param ProjectGenre $genre
     */
    public function removeGenre(ProjectGenre $genre)
    {
        if (true === $this->genres->contains($genre)) {
            $this->genres->removeElement($genre);
        }
    }

    /**
     * @return mixed
     */
    public function getDirectors()
    {
        $criteria = $this->getOrderCriteria($this->directorOrder);

        return $this->directors->matching($criteria);
    }

    /**
     * @param mixed $directors
     * @return $this
     */
    public function setDirectors($directors)
    {
        if (0 < count($directors)) {
            foreach ($directors as $director) {
                $this->directors->add($director);
            }
        }

        return $this;
    }

    /**
     * @param User $director
     * @return $this
     */
    public function addDirector(User $director)
    {
        $director->addDirectorProject($this);

        if (false === $this->directors->contains($director)) {
            $this->directors->add($director);
        }

        return $this;
    }

    /**
     * @param User $director
     */
    public function removeDirector(User $director)
    {
        if (true === $this->directors->contains($director)) {
            $this->directors->removeElement($director);
        }
    }

    public function getActorsOrdered()
    {
        $criteria = $this->getOrderCriteria($this->getActorOrder());

        return $this->getActors()->matching($criteria);
    }

    /**
     * @return mixed
     */
    public function getActors()
    {
        return $this->actors;
    }

    /**
     * @param mixed $actors
     * @return $this
     */
    public function setActors($actors)
    {
        if (0 < count($actors)) {
            foreach ($actors as $actor) {
                $this->actors->add($actor);
            }
        }

        return $this;
    }

    /**
     * @param User $actor
     * @return $this
     */
    public function addActor(User $actor)
    {
        $actor->addActorProject($this);

        if (false === $this->actors->contains($actor)) {
            $this->actors->add($actor);
        }

        return $this;
    }

    /**
     * @param User $actor
     */
    public function removeActor(User $actor)
    {
        if (true === $this->actors->contains($actor)) {
            $this->actors->removeElement($actor);
        }
    }

    /**
     * @return mixed
     */
    public function getWriters()
    {
        $criteria = $this->getOrderCriteria($this->writerOrder);

        return $this->writers->matching($criteria);
    }

    /**
     * @param mixed $writers
     * @return $this
     */
    public function setWriters($writers)
    {
        if (0 < count($writers)) {
            foreach ($writers as $writer) {
                $this->writers->add($writer);
            }
        }

        return $this;
    }

    /**
     * @param User $writer
     * @return $this
     */
    public function addWriter(User $writer)
    {
        $writer->addWriterProject($this);

        if (false === $this->writers->contains($writer)) {
            $this->writers->add($writer);
        }

        return $this;
    }

    /**
     * @param User $writer
     */
    public function removeWriter(User $writer)
    {
        if (true === $this->writers->contains($writer)) {
            $this->writers->removeElement($writer);
        }
    }

    /**
     * @return mixed
     */
    public function getPrivate()
    {
        return $this->private;
    }

    /**
     * @param mixed $private
     */
    public function setPrivate($private)
    {
        $this->private = $private;
    }

    /**
     * @return mixed
     */
    public function getLogLine()
    {
        return $this->logLine;
    }

    /**
     * @param mixed $logLine
     */
    public function setLogLine($logLine)
    {
        $this->logLine = $logLine;
    }

    /**
     * @return mixed
     */
    public function getReleaseDate()
    {
        return $this->releaseDate;
    }

    /**
     * @param mixed $releaseDate
     */
    public function setReleaseDate($releaseDate)
    {
        $this->releaseDate = $releaseDate;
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
    public function getProducers()
    {
        $criteria = $this->getOrderCriteria($this->producerOrder);

        return $this->producers->matching($criteria);
    }

    /**
     * @param mixed $producers
     * @return $this
     */
    public function setProducers($producers)
    {
        if (0 < count($producers)) {
            foreach ($producers as $producer) {
                $this->producers->add($producer);
            }
        }

        return $this;
    }

    /**
     * @param User $producer
     * @return $this
     */
    public function addProducer(User $producer)
    {
        $producer->addProducerProject($this);

        if (false === $this->producers->contains($producer)) {
            $this->producers->add($producer);
        }

        return $this;
    }

    /**
     * @param User $producer
     */
    public function removeProducer(User $producer)
    {
        if (true === $this->producers->contains($producer)) {
            $this->producers->removeElement($producer);
        }
    }



    /**
     * @return mixed
     */
    public function getCollaborators()
    {
        $criteria = $this->getOrderCriteria($this->collaboratorOrder);

        return $this->collaborators->matching($criteria);
    }

    /**
     * @param mixed $collaborators
     * @return $this
     */
    public function setCollaborators($collaborators)
    {
        if (0 < count($collaborators)) {
            foreach ($collaborators as $collaborator) {
                $this->collaborators->add($collaborator);
            }
        }

        return $this;
    }

    /**
     * @param User $collaborator
     * @return $this
     */
    public function addCollaborator(User $collaborator)
    {
        $collaborator->addCollaboratorProject($this);

        if (false === $this->collaborators->contains($collaborator)) {
            $this->collaborators->add($collaborator);
        }

        return $this;
    }

    /**
     * @param User $collaborator
     */
    public function removeCollaborator(User $collaborator)
    {
        if (true === $this->collaborators->contains($collaborator)) {
            $this->collaborators->removeElement($collaborator);
        }
    }

    /**
     * @return mixed
     */
    public function getMicrositeEnabled()
    {
        return $this->micrositeEnabled;
    }

    /**
     * @param mixed $micrositeEnabled
     */
    public function setMicrositeEnabled($micrositeEnabled)
    {
        $this->micrositeEnabled = $micrositeEnabled;
    }

    /**
     * @return mixed
     */
    public function getMicrositeStyle()
    {
        return $this->micrositeStyle;
    }

    /**
     * @param mixed $micrositeStyle
     */
    public function setMicrositeStyle($micrositeStyle)
    {
        $this->micrositeStyle = $micrositeStyle;
    }

    /**
     * @return mixed
     */
    public function getMicrositeStyleObject()
    {
        return $this->micrositeStyleObject;
    }

    /**
     * @param File $micrositeStyleObject
     */
    public function setMicrositeStyleObject(File $micrositeStyleObject)
    {
        $this->micrositeStyleObject = $micrositeStyleObject;

        if ($micrositeStyleObject) {
            $this->updated = new \DateTime('now');
        }
    }


    /**
     * @return mixed
     */
    public function getMicrositeTemplate()
    {
        return $this->micrositeTemplate;
    }

    /**
     * @param mixed $micrositeTemplate
     */
    public function setMicrositeTemplate($micrositeTemplate)
    {
        $this->micrositeTemplate = $micrositeTemplate;
    }

    /**
     * @return mixed
     */
    public function getMicrositeTemplateObject()
    {
        return $this->micrositeTemplateObject;
    }

    /**
     * @param File $micrositeTemplateObject
     */
    public function setMicrositeTemplateObject(File $micrositeTemplateObject)
    {
        $this->micrositeTemplateObject = $micrositeTemplateObject;

        if ($micrositeTemplateObject) {
            $this->updated = new \DateTime('now');
        }
    }

    /**
     * @return mixed
     */
    public function getMicrositeScript()
    {
        return $this->micrositeScript;
    }

    /**
     * @param $micrositeScript
     */
    public function setMicrositeScript($micrositeScript)
    {
        $this->micrositeScript = $micrositeScript;
    }

    /**
     * @return mixed
     */
    public function getMicrositeScriptObject()
    {
        return $this->micrositeScriptObject;
    }

    /**
     * @param File $micrositeScriptObject
     */
    public function setMicrositeScriptObject(File $micrositeScriptObject)
    {
        $this->micrositeScriptObject = $micrositeScriptObject;

        if ($micrositeScriptObject) {
            $this->updated = new \DateTime('now');
        }
    }

    /**
     * @return mixed
     */
    public function getMicrositeBackground()
    {
        return $this->micrositeBackground;
    }

    /**
     * @param mixed $micrositeBackground
     */
    public function setMicrositeBackground($micrositeBackground)
    {
        $this->micrositeBackground = $micrositeBackground;
    }

    /**
     * @return mixed
     */
    public function getMicrositeBackgroundObject()
    {
        return $this->micrositeBackgroundObject;
    }

    /**
     * @param File $micrositeBackgroundObject
     */
    public function setMicrositeBackgroundObject(File $micrositeBackgroundObject)
    {
        $this->micrositeBackgroundObject = $micrositeBackgroundObject;

        if ($micrositeBackgroundObject) {
            $this->updated = new \DateTime('now');
        }
    }

    /**
     * @return mixed
     */
    public function getArchived()
    {
        return $this->archived;
    }

    /**
     * @param mixed $archived
     */
    public function setArchived($archived)
    {
        $this->archived = $archived;
    }


    /**
     * @return mixed
     */
    public function getSites()
    {
        return $this->sites;
    }

    /**
     * @param mixed $sites
     * @return $this
     */
    public function setSites($sites)
    {
        if (0 < count($sites)) {
            foreach ($sites as $site) {
                $this->sites->add($site);
            }
        }

        return $this;
    }

    /**
     * @param User $site
     * @return $this
     */
    public function addSite(Site $site)
    {
        $site->addProject($this);

        if (false === $this->sites->contains($site)) {
            $this->sites->add($site);
        }

        return $this;
    }

    /**
     * @param User $site
     */
    public function removeSite(Site $site)
    {
        if (true === $this->sites->contains($site)) {
            $this->sites->removeElement($site);
        }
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
    public function getDirectorOrder()
    {
        return $this->directorOrder;
    }

    /**
     * @param mixed $directorOrder
     */
    public function setDirectorOrder($directorOrder)
    {
        $this->directorOrder = $directorOrder;
    }

    /**
     * @return mixed
     */
    public function getDirectorEnabled()
    {
        return $this->directorEnabled;
    }

    /**
     * @param mixed $directorEnabled
     */
    public function setDirectorEnabled($directorEnabled)
    {
        $this->directorEnabled = $directorEnabled;
    }

    /**
     * @return mixed
     */
    public function getProducerOrder()
    {
        return $this->producerOrder;
    }

    /**
     * @param mixed $producerOrder
     */
    public function setProducerOrder($producerOrder)
    {
        $this->producerOrder = $producerOrder;
    }

    /**
     * @return mixed
     */
    public function getProducerEnabled()
    {
        return $this->producerEnabled;
    }

    /**
     * @param mixed $producerEnabled
     */
    public function setProducerEnabled($producerEnabled)
    {
        $this->producerEnabled = $producerEnabled;
    }

    /**
     * @return mixed
     */
    public function getActorOrder()
    {
        return $this->actorOrder;
    }

    /**
     * @param mixed $actorOrder
     */
    public function setActorOrder($actorOrder)
    {
        $this->actorOrder = $actorOrder;
    }

    /**
     * @return mixed
     */
    public function getActorEnabled()
    {
        return $this->actorEnabled;
    }

    /**
     * @param mixed $actorEnabled
     */
    public function setActorEnabled($actorEnabled)
    {
        $this->actorEnabled = $actorEnabled;
    }

    /**
     * @return mixed
     */
    public function getWriterOrder()
    {
        return $this->writerOrder;
    }

    /**
     * @param mixed $writerOrder
     */
    public function setWriterOrder($writerOrder)
    {
        $this->writerOrder = $writerOrder;
    }

    /**
     * @return mixed
     */
    public function getWriterEnabled()
    {
        return $this->writerEnabled;
    }

    /**
     * @param mixed $writerEnabled
     */
    public function setWriterEnabled($writerEnabled)
    {
        $this->writerEnabled = $writerEnabled;
    }

    /**
     * @return mixed
     */
    public function getCollaboratorOrder()
    {
        return $this->collaboratorOrder;
    }

    /**
     * @param mixed $collaboratorOrder
     */
    public function setCollaboratorOrder($collaboratorOrder)
    {
        $this->collaboratorOrder = $collaboratorOrder;
    }

    /**
     * @return mixed
     */
    public function getCollaboratorEnabled()
    {
        return $this->collaboratorEnabled;
    }

    /**
     * @param mixed $collaboratorEnabled
     */
    public function setCollaboratorEnabled($collaboratorEnabled)
    {
        $this->collaboratorEnabled = $collaboratorEnabled;
    }

    private function getOrderCriteria($orderType)
    {
        $criteria = Criteria::create();

        switch ($orderType) {
            case UserOrderModel::ORDER_FIRST_NAME:
                $criteria->orderBy([
                    'firstname' => Criteria::ASC
                ]);
                break;
            case UserOrderModel::ORDER_LAST_NAME:
                $criteria->orderBy([
                    'lastname' => Criteria::ASC
                ]);
                break;
            case UserOrderModel::ORDER_CREATED:
                $criteria->orderBy([
                    'created' => Criteria::ASC
                ]);
                break;
        }

        return $criteria;
    }
}
