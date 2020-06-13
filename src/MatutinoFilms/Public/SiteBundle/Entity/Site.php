<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\SiteBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use MatutinoFilms\ProjectBundle\Entity\Project;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @ORM\Entity(
 *     repositoryClass="MatutinoFilms\SiteBundle\Repository\SiteRepository"
 * )
 * @ORM\Table(
 *     name="`site`"
 * )
 * @Vich\Uploadable
 */
class Site
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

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
     *     mapping="site_logo",
     *     fileNameProperty="logo"
     * )
     */
    protected $logoImage;

    /**
     * @ORM\Column(
     *     name="`title`",
     *     type="string",
     *     length=150
     * )
     */
    protected $title;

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
     *     name="`welcome`",
     *     type="text",
     *     length=250,
     *     nullable=true
     * )
     */
    protected $welcome;

    /**
     * @ORM\Column(
     *     name="`welcome_meta_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $welcomeMetaEnabled = false;

    /**
     * @ORM\Column(
     *     name="`about`",
     *     type="text",
     *     nullable=true
     * )
     */
    protected $about;

    /**
     * @ORM\Column(
     *     name="`address`",
     *     type="string",
     *     length=250,
     *     nullable=true
     * )
     */
    protected $address;

    /**
     * @ORM\Column(
     *     name="`telephone`",
     *     type="string",
     *     length=25,
     *     nullable=true
     * )
     */
    protected $telephone;

    /**
     * @ORM\Column(
     *     name="`mobile`",
     *     type="string",
     *     length=25,
     *     nullable=true
     * )
     */
    protected $mobile;

    /**
     * @ORM\Column(
     *     name="`email`",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $email;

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
     *     name="`imdb_type`",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $imdbType;

    /**
     * @ORM\Column(
     *     name="instagram",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={
     *          "default": null
     *     }
     * )
     */
    protected $instagram;

    /**
     * @ORM\Column(
     *     name="instagram_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     }
     * )
     */
    protected $instagramEnabled;

    /**
     * @ORM\Column(
     *     name="password",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={
     *          "default": null
     *     }
     * )
     */
    protected $password;

    /**
     * @ORM\Column(
     *     name="password_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     }
     * )
     */
    protected $passwordEnabled;

    /**
     * @ORM\Column(
     *     name="`twitter`",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $twitter;

    /**
     * @ORM\Column(
     *     name="`facebook`",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $facebook;

    /**
     * @ORM\Column(
     *     name="`appear_in`",
     *     type="string",
     *     length=150,
     *     nullable=true
     * )
     */
    protected $appearIn;

    /**
     * @ORM\Column(
     *     name="`maintenance_mode`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $maintenanceMode = false;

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
     *     name="`twitter_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $twitterEnabled = true;

    /**
     * @ORM\Column(
     *     name="`facebook_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $facebookEnabled = true;

    /**
     * @ORM\Column(
     *     name="`email_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $emailEnabled = true;

    /**
     * @ORM\Column(
     *     name="`telephone_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $telephoneEnabled = true;

    /**
     * @ORM\Column(
     *     name="`appear_in_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     *     )
     */
    protected $appearInEnabled = true;

    /**
     * @ORM\Column(
     *     name="`mobile_enabled`",
     *     type="boolean"
     * )
     */
    protected $mobileEnabled = false;

    /**
     * @ORM\Column(
     *     name="login_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $loginEnabled = true;

    /**
     * @ORM\Column(
     *     name="document_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $documentEnabled = true;

    /**
     * @ORM\Column(
     *     name="search_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $searchEnabled = true;

    /**
     * @ORM\Column(
     *     name="header_type",
     *     type="string",
     *     length=25,
     *     nullable=true,
     *     options={
     *          "default": null
     *     }
     * )
     */
    protected $headerType;

    /**
     * @ORM\Column(
     *     name="header_images",
     *     type="json_array",
     *     nullable=true
     * )
     */
    protected $headerImages;

    /**
     * @ORM\Column(
     *     name="header_video",
     *     type="string",
     *     length=255,
     *     nullable=true,
     *     options={
     *          "default": null
     *     }
     * )
     */
    protected $headerVideo;

    /**
     * @ORM\Column(
     *     name="enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $enabled = true;

    /**
     * @ORM\Column(
     *     name="salt",
     *     type="string",
     *     length=32
     * )
     */
    protected $salt;

    /**
     * @ORM\Column(
     *     name="url",
     *     type="string",
     *     length=256,
     *     nullable=true
     * )
     */
    protected $url;

    /**
     * @ORM\Column(
     *     name="url_dev",
     *     type="string",
     *     length=256,
     *     nullable=true
     * )
     */
    protected $urlDev;

    /**
     * @ORM\Column(
     *     name="url_stage",
     *     type="string",
     *     length=256,
     *     nullable=true
     * )
     */
    protected $urlStage;

    /**
     * @ORM\Column(
     *     name="google_analytics",
     *     type="string",
     *     length=256,
     *     nullable=true
     * )
     */
    protected $googleAnalytics;

    /**
     * @ORM\Column(
     *     name="google_analytics_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     }
     * )
     */
    protected $googleAnalyticsEnabled = false;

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
     * @ORM\Column(
     *     name="meta_copyright",
     *     type="string",
     *     length=256,
     *     nullable=true
     * )
     */
    protected $metaCopyright;

    /**
     * @ORM\Column(
     *     name="template",
     *     type="string",
     *     length=150,
     *     nullable=false
     * )
     */
    protected $template;

    /**
     * @ORM\Column(
     *     name="allow_profile_claim",
     *     type="boolean",
     *     options={
     *          "default": false
     *     }
     * )
     */
    protected $allowProfileClaim = false;

    /**
     * @ORM\Column(
     *     name="footer_enabled",
     *     type="boolean",
     *     options={
     *          "default": true
     *     }
     * )
     */
    protected $footerEnabled = true;

    /**
     * @ORM\ManyToMany(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     mappedBy="sites",
     *     fetch="EXTRA_LAZY"
     * )
     */
    protected $projects;

    /**
     * @ORM\ManyToOne(
     *     targetEntity="MatutinoFilms\ProjectBundle\Entity\Project",
     *     cascade={"persist"},
     *     fetch="EAGER"
     * )
     * @ORM\JoinColumn(
     *     name="`landing_page_project`",
     *     referencedColumnName="`id`"
     * )
     */
    protected $landingPageProject;

    /**
     * @ORM\Column(
     *     name="`landing_page_project_enabled`",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $landingPageProjectEnabled = false;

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
     * @return mixed
     */
    public function getTemplate()
    {
        return $this->template;
    }

    /**
     * @param mixed $template
     */
    public function setTemplate($template)
    {
        $this->template = $template;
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
     * @return string
     */
    public function __toString()
    {
        return (string) $this->slug;
    }

    public function __construct()
    {
        $this->projects = new ArrayCollection();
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
    public function getAbout()
    {
        return $this->about;
    }

    /**
     * @param mixed $about
     */
    public function setAbout($about)
    {
        $this->about = $about;
    }

    /**
     * @return mixed
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * @param mixed $address
     */
    public function setAddress($address)
    {
        $this->address = $address;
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
    public function getMobile()
    {
        return $this->mobile;
    }

    /**
     * @param mixed $mobile
     */
    public function setMobile($mobile)
    {
        $this->mobile = $mobile;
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
    public function getMaintenanceMode()
    {
        return $this->maintenanceMode;
    }

    /**
     * @param mixed $maintenanceMode
     */
    public function setMaintenanceMode($maintenanceMode)
    {
        $this->maintenanceMode = $maintenanceMode;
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
    public function getTelephoneEnabled()
    {
        return $this->telephoneEnabled;
    }

    /**
     * @param mixed $telephoneEnabled
     */
    public function setTelephoneEnabled($telephoneEnabled)
    {
        $this->telephoneEnabled = $telephoneEnabled;
    }

    /**
     * @return mixed
     */
    public function getMobileEnabled()
    {
        return $this->mobileEnabled;
    }

    /**
     * @param mixed $mobileEnabled
     */
    public function setMobileEnabled($mobileEnabled)
    {
        $this->mobileEnabled = $mobileEnabled;
    }

    /**
     * @return mixed
     */
    public function getWelcome()
    {
        return $this->welcome;
    }

    /**
     * @param mixed $welcome
     */
    public function setWelcome($welcome)
    {
        $this->welcome = $welcome;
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
    public function getAppearIn()
    {
        return $this->appearIn;
    }

    /**
     * @param mixed $appearIn
     */
    public function setAppearIn($appearIn)
    {
        $this->appearIn = $appearIn;
    }

    /**
     * @return mixed
     */
    public function getAppearInEnabled()
    {
        return $this->appearInEnabled;
    }

    /**
     * @param mixed $appearInEnabled
     */
    public function setAppearInEnabled($appearInEnabled)
    {
        $this->appearInEnabled = $appearInEnabled;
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
    public function getImdbType()
    {
        return $this->imdbType;
    }

    /**
     * @param mixed $imdbType
     */
    public function setImdbType($imdbType)
    {
        $this->imdbType = $imdbType;
    }

    /**
     * @return mixed
     */
    public function getLoginEnabled()
    {
        return $this->loginEnabled;
    }

    /**
     * @param mixed $loginEnabled
     */
    public function setLoginEnabled($loginEnabled)
    {
        $this->loginEnabled = $loginEnabled;
    }

    /**
     * @return mixed
     */
    public function getDocumentEnabled()
    {
        return $this->documentEnabled;
    }

    /**
     * @param mixed $documentEnabled
     */
    public function setDocumentEnabled($documentEnabled)
    {
        $this->documentEnabled = $documentEnabled;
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
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param mixed $url
     */
    public function setUrl($url)
    {
        $this->url = $url;
    }

    /**
     * @return mixed
     */
    public function getProjects()
    {
        return $this->projects;
    }

    /**
     * @param mixed $projects
     * @return $this
     */
    public function setActorProjects($projects)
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
        if (null === $this->projects) {
            $this->projects[] = $project;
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
            $this->projects->remove($project);
        }
    }

    /**
     * @return mixed
     */
    public function getSearchEnabled()
    {
        return $this->searchEnabled;
    }

    /**
     * @param mixed $searchEnabled
     */
    public function setSearchEnabled($searchEnabled)
    {
        $this->searchEnabled = $searchEnabled;
    }

    /**
     * @return mixed
     */
    public function getAllowProfileClaim()
    {
        return $this->allowProfileClaim;
    }

    /**
     * @param mixed $allowProfileClaim
     */
    public function setAllowProfileClaim($allowProfileClaim)
    {
        $this->allowProfileClaim = $allowProfileClaim;
    }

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
     * @return mixed
     */
    public function getUrlDev()
    {
        return $this->urlDev;
    }

    /**
     * @param mixed $urlDev
     */
    public function setUrlDev($urlDev)
    {
        $this->urlDev = $urlDev;
    }

    /**
     * @return mixed
     */
    public function getUrlStage()
    {
        return $this->urlStage;
    }

    /**
     * @param mixed $urlStage
     */
    public function setUrlStage($urlStage)
    {
        $this->urlStage = $urlStage;
    }

    /**
     * @return mixed
     */
    public function getGoogleAnalytics()
    {
        return $this->googleAnalytics;
    }

    /**
     * @param mixed $googleAnalytics
     */
    public function setGoogleAnalytics($googleAnalytics)
    {
        $this->googleAnalytics = $googleAnalytics;
    }

    /**
     * @return mixed
     */
    public function getGoogleAnalyticsEnabled()
    {
        return $this->googleAnalyticsEnabled;
    }

    /**
     * @param mixed $googleAnalyticsEnabled
     */
    public function setGoogleAnalyticsEnabled($googleAnalyticsEnabled)
    {
        $this->googleAnalyticsEnabled = $googleAnalyticsEnabled;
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
    public function getWelcomeMetaEnabled()
    {
        return $this->welcomeMetaEnabled;
    }

    /**
     * @param mixed $welcomeMetaEnabled
     */
    public function setWelcomeMetaEnabled($welcomeMetaEnabled)
    {
        $this->welcomeMetaEnabled = $welcomeMetaEnabled;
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
     * @return mixed
     */
    public function getMetaCopyright()
    {
        return $this->metaCopyright;
    }

    /**
     * @param mixed $metaCopyright
     */
    public function setMetaCopyright($metaCopyright)
    {
        $this->metaCopyright = $metaCopyright;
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
     * @return mixed
     */
    public function getPasswordEnabled()
    {
        return $this->passwordEnabled;
    }

    /**
     * @param mixed $passwordEnabled
     */
    public function setPasswordEnabled($passwordEnabled)
    {
        $this->passwordEnabled = $passwordEnabled;
    }

    /**
     * @return mixed
     */
    public function getSalt()
    {
        return $this->salt;
    }

    /**
     * @param mixed $salt
     */
    public function setSalt($salt)
    {
        $this->salt = $salt;
    }

    /**
     * @return mixed
     */
    public function getHeaderType()
    {
        return $this->headerType;
    }

    /**
     * @param mixed $headerType
     */
    public function setHeaderType($headerType)
    {
        $this->headerType = $headerType;
    }

    /**
     * @return \ArrayIterator|\Traversable
     * @throws \Exception
     */
    public function getHeaderImages()
    {
        $images = new ArrayCollection($this->headerImages);

        $iterator = $images->getIterator();

// define ordering closure, using preferred comparison method/field
        $iterator->uasort(function ($first, $second) {
            return (int) $first['position'] > (int) $second['position'] ? 1 : -1;
        });

// return the ordered iterator
        return $iterator;

        #return $this->headerImages;
    }

    /**
     * @param mixed $headerImages
     */
    public function setHeaderImages($headerImages)
    {
        $this->headerImages = $headerImages;
    }

    /**
     * @param $position
     * @return mixed
     * @throws \Exception
     */
    public function getHeaderImage($position)
    {
        foreach($this->getHeaderImages() as $image) {
            if ($image['position'] == $position) {
                return $image['image'];
            }
        }
    }

    /**
     * @return mixed
     */
    public function getHeaderVideo()
    {
        return $this->headerVideo;
    }

    /**
     * @param mixed $headerVideo
     */
    public function setHeaderVideo($headerVideo)
    {
        $this->headerVideo = $headerVideo;
    }

    /**
     * @return mixed
     */
    public function getFooterEnabled()
    {
        return $this->footerEnabled;
    }

    /**
     * @param mixed $footerEnabled
     */
    public function setFooterEnabled($footerEnabled)
    {
        $this->footerEnabled = $footerEnabled;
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

    /**
     * @return bool
     */
    public function isLandingPageProjectEnabled()
    {
        return $this->landingPageProjectEnabled;
    }

    /**
     * @param bool $landingPageProjectEnabled
     */
    public function setLandingPageProjectEnabled($landingPageProjectEnabled)
    {
        $this->landingPageProjectEnabled = $landingPageProjectEnabled;
    }


}
