<?php
namespace MatutinoFilms\ProjectBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Locale;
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
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\ProjectPartner",
     *     inversedBy="projects",
     *     cascade={"persist"},
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_partners",
     *     joinColumns={@ORM\JoinColumn(name="project_id", referencedColumnName="id")},
     *     inverseJoinColumns={@ORM\JoinColumn(name="partner_id", referencedColumnName="id")} )
     * )
     */
    private $partners;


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
     *     inversedBy="coProducerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_co_producers"
     * )
     */
    protected $coProducers;

    /**
     * @ORM\Column(
     *     name="co_producer_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $coProducerOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="co_producer_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $coProducerEnabled = true;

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
     *     inversedBy="authorProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_authors"
     * )
     */
    protected $authors;

    /**
     * @ORM\Column(
     *     name="author_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $authorOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="author_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $authorEnabled = true;


    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="associateProducerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_associate_producers"
     * )
     */
    protected $associateProducers;

    /**
     * @ORM\Column(
     *     name="associate_producer_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $associateProducerOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="associate_producer_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $associateProducerEnabled = true;



    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="lineProducerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_line_producers"
     * )
     */
    protected $lineProducers;

    /**
     * @ORM\Column(
     *     name="line_producer_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $lineProducerOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="line_producer_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $lineProducerEnabled = true;




    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="creatorProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_creators"
     * )
     */
    protected $creators;

    /**
     * @ORM\Column(
     *     name="creator_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $creatorOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="creator_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $creatorEnabled = true;




    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="characterProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_characters"
     * )
     */
    protected $characters;

    /**
     * @ORM\Column(
     *     name="character_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $characterOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="character_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $characterEnabled = true;






    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="executiveProducerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_executive_producers"
     * )
     */
    protected $executiveProducers;

    /**
     * @ORM\Column(
     *     name="executive_producer_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $executiveProducerOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="executive_producer_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $executiveProducerEnabled = true;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="coExecutiveProducerProjects",
     *     fetch="EXTRA_LAZY"
     * )
     * @ORM\JoinTable(
     *     name="rel_projects_co_executive_producers"
     * )
     */
    protected $coExecutiveProducers;

    /**
     * @ORM\Column(
     *     name="co_executive_producer_order",
     *     type="string",
     *     length=25
     * )
     */
    protected $coExecutiveProducerOrder = UserOrderModel::ORDER_LAST_NAME;

    /**
     * @ORM\Column(
     *     name="co_executive_producer_enabled",
     *     type="boolean",
     *     options={"default": true},
     *     nullable=true
     * )
     */
    protected $coExecutiveProducerEnabled = true;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\UserBundle\Entity\User",
     *     inversedBy="collaboratorProjects",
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
     * @ORM\Column(
     *     name="camera",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $camera;

    /**
     * @ORM\Column(
     *     name="sound_mix",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $soundMix;

    /**
     * @ORM\Column(
     *     name="color",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $color;

    /**
     * @ORM\Column(
     *     name="printed_film_format",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $printedFilmFormat;

    /**
     * @ORM\Column(
     *     name="aspect_ratio",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $aspectRatio;

    /**
     * @ORM\Column(
     *     name="laboratory",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $laboratory;

    /**
     * @ORM\Column(
     *     name="post_production",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $postProduction;

    /**
     * @ORM\Column(
     *     name="total_run_time",
     *     type="integer",
     *     nullable=true
     * )
     */
    protected $totalRunTime;

    /**
     * @ORM\Column(
     *     name="language",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $language;

    /**
     * @return mixed
     */
    public function getColor()
    {
        return $this->color;
    }

    /**
     * @param mixed $color
     */
    public function setColor($color)
    {
        $this->color = $color;
    }

    /**
     * @return mixed
     */
    public function getPrintedFilmFormat()
    {
        return $this->printedFilmFormat;
    }

    /**
     * @param mixed $printedFilmFormat
     */
    public function setPrintedFilmFormat($printedFilmFormat)
    {
        $this->printedFilmFormat = $printedFilmFormat;
    }

    /**
     * @return mixed
     */
    public function getAspectRatio()
    {
        return $this->aspectRatio;
    }

    /**
     * @param mixed $aspectRatio
     */
    public function setAspectRatio($aspectRatio)
    {
        $this->aspectRatio = $aspectRatio;
    }

    /**
     * @return mixed
     */
    public function getLaboratory()
    {
        return $this->laboratory;
    }

    /**
     * @param mixed $laboratory
     */
    public function setLaboratory($laboratory)
    {
        $this->laboratory = $laboratory;
    }

    /**
     * @return mixed
     */
    public function getPostProduction()
    {
        return $this->postProduction;
    }

    /**
     * @param mixed $postProduction
     */
    public function setPostProduction($postProduction)
    {
        $this->postProduction = $postProduction;
    }

    /**
     * @return mixed
     */
    public function getTotalRunTime()
    {
        return $this->totalRunTime;
    }

    /**
     * @param mixed $totalRunTime
     */
    public function setTotalRunTime($totalRunTime)
    {
        $this->totalRunTime = $totalRunTime;
    }

    /**
     * @return mixed
     */
    public function getLanguage($fullName = false)
    {
        if (true == $fullName) {
            if (true == is_null($this->language) || 0 == count($this->language)) {
                return [];
            }

            $array = [];
            foreach($this->language as $language)
            {
                $array[] = Locale::getDisplayName($language);
            }

            return $array;
        }

        return $this->language;
    }

    /**
     * @param mixed $language
     */
    public function setLanguage($language)
    {
        $this->language = $language;
    }



    /**
     * @return mixed
     */
    public function getCamera()
    {
        return $this->camera;
    }

    /**
     * @param mixed $camera
     */
    public function setCamera($camera)
    {
        $this->camera = $camera;
    }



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
        $this->partners = new ArrayCollection();  
        $this->audiences = new ArrayCollection();
        $this->genres = new ArrayCollection();
        $this->directors = new ArrayCollection();
        $this->actors = new ArrayCollection();
        $this->writers = new ArrayCollection();
        $this->authors = new ArrayCollection();
        $this->associateProducers = new ArrayCollection();
        $this->lineProducers = new ArrayCollection();
        $this->creators = new ArrayCollection();
        $this->characters = new ArrayCollection();
        $this->coProducers = new ArrayCollection();
        $this->producers = new ArrayCollection();
        $this->executiveProducers = new ArrayCollection();
        $this->coExecutiveProducers = new ArrayCollection();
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
     * @throws \Exception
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
     * @throws \Exception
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
    public function getPartners()
    {
        return $this->partners;
    }

    /**
     * @param mixed $partners
     * @return $this
     */
    public function setPartners($partners)
    {
        if (0 < count($partners)) {
            foreach ($partners as $partner) {
                $this->partners->add($partner);
            }
        }

        return $this;
    }

    /**
     * @param ProjectPartner $partner
     * @return $this
     */
    public function addPartner(ProjectPartner $partner)
    {
        $partner->addProject($this);

        if (false === $this->partners->contains($partner)) {
            $this->partners->add($partner);
        }

        return $this;
    }

    /**
     * @param ProjectPartner $partner
     */
    public function removePartner(ProjectPartner $partner)
    {
        if (true === $this->partners->contains($partner)) {
            $this->partners->removeElement($partner);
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

    /**
     * @return mixed
     */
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
    public function getAuthors()
    {
        $criteria = $this->getOrderCriteria($this->authorOrder);

        return $this->authors->matching($criteria);
    }

    /**
     * @param mixed $authors
     * @return $this
     */
    public function setAuthors($authors)
    {
        if (0 < count($authors)) {
            foreach ($authors as $author) {
                $this->authors->add($author);
            }
        }

        return $this;
    }

    /**
     * @param User $author
     * @return $this
     */
    public function addAuthor(User $author)
    {
        $author->addAuthorProject($this);

        if (false === $this->authors->contains($author)) {
            $this->authors->add($author);
        }

        return $this;
    }

    /**
     * @param User $author
     */
    public function removeAuthor(User $author)
    {
        if (true === $this->authors->contains($author)) {
            $this->authors->removeElement($author);
        }
    }

    /**
     * @return string
     */
    public function getAuthorOrder()
    {
        return $this->authorOrder;
    }

    /**
     * @param string $authorOrder
     */
    public function setAuthorOrder($authorOrder)
    {
        $this->authorOrder = $authorOrder;
    }

    /**
     * @return bool
     */
    public function getAuthorEnabled()
    {
        return $this->authorEnabled;
    }

    /**
     * @param bool $authorEnabled
     */
    public function setAuthorEnabled($authorEnabled)
    {
        $this->authorEnabled = $authorEnabled;
    }










    /**
     * @return mixed
     */
    public function getAssociateProducers()
    {
        $criteria = $this->getOrderCriteria($this->associateProducerOrder);

        return $this->associateProducers->matching($criteria);
    }

    /**
     * @param mixed $associateProducers
     * @return $this
     */
    public function setAssociateProducers($associateProducers)
    {
        if (0 < count($associateProducers)) {
            foreach ($associateProducers as $associateProducer) {
                $this->associateProducers->add($associateProducer);
            }
        }

        return $this;
    }

    /**
     * @param User $associateProducer
     * @return $this
     */
    public function addAssociateProducer(User $associateProducer)
    {
        $associateProducer->addAssociateProducerProject($this);

        if (false === $this->associateProducers->contains($associateProducer)) {
            $this->associateProducers->add($associateProducer);
        }

        return $this;
    }

    /**
     * @param User $associateProducer
     */
    public function removeAssociateProducer(User $associateProducer)
    {
        if (true === $this->associateProducers->contains($associateProducer)) {
            $this->associateProducers->removeElement($associateProducer);
        }
    }

    /**
     * @return string
     */
    public function getAssociateProducerOrder()
    {
        return $this->associateProducerOrder;
    }

    /**
     * @param string $associateProducerOrder
     */
    public function setAssociateProducerOrder($associateProducerOrder)
    {
        $this->associateProducerOrder = $associateProducerOrder;
    }

    /**
     * @return bool
     */
    public function getAssociateProducerEnabled()
    {
        return $this->associateProducerEnabled;
    }

    /**
     * @param bool $associateProducerEnabled
     */
    public function setAssociateProducerEnabled($associateProducerEnabled)
    {
        $this->associateProducerEnabled = $associateProducerEnabled;
    }





















    /**
     * @return mixed
     */
    public function getLineProducers()
    {
        $criteria = $this->getOrderCriteria($this->lineProducerOrder);

        return $this->lineProducers->matching($criteria);
    }

    /**
     * @param mixed $lineProducers
     * @return $this
     */
    public function setLineProducers($lineProducers)
    {
        if (0 < count($lineProducers)) {
            foreach ($lineProducers as $lineProducer) {
                $this->lineProducers->add($lineProducer);
            }
        }

        return $this;
    }

    /**
     * @param User $lineProducer
     * @return $this
     */
    public function addLineProducer(User $lineProducer)
    {
        $lineProducer->addLineProducerProject($this);

        if (false === $this->lineProducers->contains($lineProducer)) {
            $this->lineProducers->add($lineProducer);
        }

        return $this;
    }

    /**
     * @param User $lineProducer
     */
    public function removeLineProducer(User $lineProducer)
    {
        if (true === $this->lineProducers->contains($lineProducer)) {
            $this->lineProducers->removeElement($lineProducer);
        }
    }

    /**
     * @return string
     */
    public function getLineProducerOrder()
    {
        return $this->lineProducerOrder;
    }

    /**
     * @param string $lineProducerOrder
     */
    public function setLineProducerOrder($lineProducerOrder)
    {
        $this->lineProducerOrder = $lineProducerOrder;
    }

    /**
     * @return bool
     */
    public function getLineProducerEnabled()
    {
        return $this->lineProducerEnabled;
    }

    /**
     * @param bool $lineProducerEnabled
     */
    public function setLineProducerEnabled($lineProducerEnabled)
    {
        $this->lineProducerEnabled = $lineProducerEnabled;
    }














    /**
     * @return mixed
     */
    public function getCreators()
    {
        $criteria = $this->getOrderCriteria($this->creatorOrder);

        return $this->creators->matching($criteria);
    }

    /**
     * @param mixed $creators
     * @return $this
     */
    public function setCreators($creators)
    {
        if (0 < count($creators)) {
            foreach ($creators as $creator) {
                $this->creators->add($creator);
            }
        }

        return $this;
    }

    /**
     * @param User $creator
     * @return $this
     */
    public function addCreator(User $creator)
    {
        $creator->addCreatorProject($this);

        if (false === $this->creators->contains($creator)) {
            $this->creators->add($creator);
        }

        return $this;
    }

    /**
     * @param User $creator
     */
    public function removeCreator(User $creator)
    {
        if (true === $this->creators->contains($creator)) {
            $this->creators->removeElement($creator);
        }
    }

    /**
     * @return string
     */
    public function getCreatorOrder()
    {
        return $this->creatorOrder;
    }

    /**
     * @param string $creatorOrder
     */
    public function setCreatorOrder($creatorOrder)
    {
        $this->creatorOrder = $creatorOrder;
    }

    /**
     * @return bool
     */
    public function getCreatorEnabled()
    {
        return $this->creatorEnabled;
    }

    /**
     * @param bool $creatorEnabled
     */
    public function setCreatorEnabled($creatorEnabled)
    {
        $this->creatorEnabled = $creatorEnabled;
    }














    /**
     * @return mixed
     */
    public function getCharacters()
    {
        $criteria = $this->getOrderCriteria($this->characterOrder);

        return $this->characters->matching($criteria);
    }

    /**
     * @param mixed $characters
     * @return $this
     */
    public function setCharacters($characters)
    {
        if (0 < count($characters)) {
            foreach ($characters as $character) {
                $this->characters->add($character);
            }
        }

        return $this;
    }

    /**
     * @param User $character
     * @return $this
     */
    public function addCharacter(User $character)
    {
        $character->addCharacterProject($this);

        if (false === $this->characters->contains($character)) {
            $this->characters->add($character);
        }

        return $this;
    }

    /**
     * @param User $character
     */
    public function removeCharacter(User $character)
    {
        if (true === $this->characters->contains($character)) {
            $this->characters->removeElement($character);
        }
    }

    /**
     * @return string
     */
    public function getCharacterOrder()
    {
        return $this->characterOrder;
    }

    /**
     * @param string $characterOrder
     */
    public function setCharacterOrder($characterOrder)
    {
        $this->characterOrder = $characterOrder;
    }

    /**
     * @return bool
     */
    public function getCharacterEnabled()
    {
        return $this->characterEnabled;
    }

    /**
     * @param bool $characterEnabled
     */
    public function setCharacterEnabled($characterEnabled)
    {
        $this->characterEnabled = $characterEnabled;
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


    /**
     * @return mixed
     */
    public function getCoProducers()
    {
        $criteria = $this->getOrderCriteria($this->coProducerOrder);

        return $this->coProducers->matching($criteria);
    }

    /**
     * @param mixed $coProducers
     * @return $this
     */
    public function setCoProducers($CoProducers)
    {
        if (0 < count($CoProducers)) {
            foreach ($CoProducers as $CoProducer) {
                $this->coProducers->add($CoProducer);
            }
        }

        return $this;
    }

    /**
     * @param User $coProducer
     * @return $this
     */
    public function addCoProducer(User $coProducer)
    {
        $coProducer->addCoProducerProject($this);

        if (false === $this->coProducers->contains($coProducer)) {
            $this->coProducers->add($coProducer);
        }

        return $this;
    }

    /**
     * @param User $coProducer
     */
    public function removeCoProducer(User $coProducer)
    {
        if (true === $this->coProducers->contains($coProducer)) {
            $this->coProducers->removeElement($coProducer);
        }
    }

    /**
     * @return mixed
     */
    public function getCoProducerOrder()
    {
        return $this->coProducerOrder;
    }

    /**
     * @param mixed $coProducerOrder
     */
    public function setCoProducerOrder($coProducerOrder)
    {
        $this->coProducerOrder = $coProducerOrder;
    }

    /**
     * @return mixed
     */
    public function getCoProducerEnabled()
    {
        return $this->coProducerEnabled;
    }

    /**
     * @param mixed $coProducerEnabled
     */
    public function setCoProducerEnabled($coProducerEnabled)
    {
        $this->coProducerEnabled = $coProducerEnabled;
    }






    /**
     * @return mixed
     */
    public function getExecutiveProducers()
    {
        $criteria = $this->getOrderCriteria($this->executiveProducerOrder);

        return $this->executiveProducers->matching($criteria);
    }

    /**
     * @param mixed $executiveProducers
     * @return $this
     */
    public function setExecutiveProducers($executiveProducers)
    {
        if (0 < count($executiveProducers)) {
            foreach ($executiveProducers as $executiveProducer) {
                $this->executiveProducers->add($executiveProducer);
            }
        }

        return $this;
    }

    /**
     * @param User $executiveProducer
     * @return $this
     */
    public function addExecutiveProducer(User $executiveProducer)
    {
        $executiveProducer->addExecutiveProducerProject($this);

        if (false === $this->executiveProducers->contains($executiveProducer)) {
            $this->executiveProducers->add($executiveProducer);
        }

        return $this;
    }

    /**
     * @param User $executiveProducer
     */
    public function removeExecutiveProducer(User $executiveProducer)
    {
        if (true === $this->executiveProducers->contains($executiveProducer)) {
            $this->executiveProducers->removeElement($executiveProducer);
        }
    }

    /**
     * @return mixed
     */
    public function getExecutiveProducerOrder()
    {
        return $this->executiveProducerOrder;
    }

    /**
     * @param mixed $executiveProducerOrder
     */
    public function setExecutiveProducerOrder($executiveProducerOrder)
    {
        $this->executiveProducerOrder = $executiveProducerOrder;
    }

    /**
     * @return mixed
     */
    public function getExecutiveProducerEnabled()
    {
        return $this->executiveProducerEnabled;
    }

    /**
     * @param mixed $executiveProducerEnabled
     */
    public function setExecutiveProducerEnabled($executiveProducerEnabled)
    {
        $this->executiveProducerEnabled = $executiveProducerEnabled;
    }





    /**
     * @return mixed
     */
    public function getCoExecutiveProducers()
    {
        $criteria = $this->getOrderCriteria($this->coExecutiveProducerOrder);

        return $this->coExecutiveProducers->matching($criteria);
    }

    /**
     * @param mixed $coExecutiveProducers
     * @return $this
     */
    public function setCoExecutiveProducers($coExecutiveProducers)
    {
        if (0 < count($coExecutiveProducers)) {
            foreach ($coExecutiveProducers as $coExecutiveProducer) {
                $this->coExecutiveProducers->add($coExecutiveProducer);
            }
        }

        return $this;
    }

    /**
     * @param User $coExecutiveProducer
     * @return $this
     */
    public function addCoExecutiveProducer(User $coExecutiveProducer)
    {
        $coExecutiveProducer->addCoExecutiveProducerProject($this);

        if (false === $this->coExecutiveProducers->contains($coExecutiveProducer)) {
            $this->coExecutiveProducers->add($coExecutiveProducer);
        }

        return $this;
    }

    /**
     * @param User $coExecutiveProducer
     */
    public function removeCoExecutiveProducer(User $coExecutiveProducer)
    {
        if (true === $this->coExecutiveProducers->contains($coExecutiveProducer)) {
            $this->coExecutiveProducers->removeElement($coExecutiveProducer);
        }
    }

    /**
     * @return mixed
     */
    public function getCoExecutiveProducerOrder()
    {
        return $this->coExecutiveProducerOrder;
    }

    /**
     * @param mixed $coExecutiveProducerOrder
     */
    public function setCoExecutiveProducerOrder($coExecutiveProducerOrder)
    {
        $this->coExecutiveProducerOrder = $coExecutiveProducerOrder;
    }

    /**
     * @return mixed
     */
    public function getCoExecutiveProducerEnabled()
    {
        return $this->coExecutiveProducerEnabled;
    }

    /**
     * @param mixed $coExecutiveProducerEnabled
     */
    public function setCoExecutiveProducerEnabled($coExecutiveProducerEnabled)
    {
        $this->coExecutiveProducerEnabled = $coExecutiveProducerEnabled;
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
                    'createdAt' => Criteria::ASC
                ]);
                break;
        }

        return $criteria;
    }

    /**
     * @return mixed
     */
    public function getSoundMix()
    {
        return $this->soundMix;
    }

    /**
     * @param mixed $soundMix
     */
    public function setSoundMix($soundMix)
    {
        $this->soundMix = $soundMix;
    }

    /**
     * @return mixed
     */
    public function getLandingPageProject()
    {
        return $this->landingPageProject;
    }

    /**
     * @param mixed $landingPageProject
     */
    public function setLandingPageProject($landingPageProject)
    {
        $this->landingPageProject = $landingPageProject;
    }

}
