<?php
namespace MatutinoFilms\SiteBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * @ORM\Entity()
 * @ORM\Table(
 *     name="`network`"
 * )
 */
class Network
{
    /**
     * @ORM\Id
     * @ORM\Column(
     *     type="integer"
     * )
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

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
     *     name="`about_short`",
     *     type="text",
     *     length=250,
     *     nullable=true
     * )
     */
    protected $welcome;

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
     *     name="privacy_policy",
     *     type="text",
     *     nullable=true
     * )
     */
    protected $privacyPolicy;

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
     *     name="network_bar_enabled",
     *     type="boolean",
     *     options={
     *          "default": false
     *     },
     *     nullable=true
     * )
     */
    protected $networkBarEnabled = false;

    /**
     * @ORM\Column(
     *     name="default_site",
     *     type="integer"
     * )
     */
    protected $defaultSite;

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
        return (string) $this->slug;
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
    public function getDefaultSite()
    {
        return $this->defaultSite;
    }

    /**
     * @param mixed $defaultSite
     */
    public function setDefaultSite($defaultSite)
    {
        $this->defaultSite = $defaultSite;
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
    public function getPrivacyPolicy()
    {
        return $this->privacyPolicy;
    }

    /**
     * @param mixed $privacyPolicy
     */
    public function setPrivacyPolicy($privacyPolicy)
    {
        $this->privacyPolicy = $privacyPolicy;
    }

    /**
     * @return mixed
     */
    public function getNetworkBarEnabled()
    {
        return $this->networkBarEnabled;
    }

    /**
     * @param mixed $networkBarEnabled
     */
    public function setNetworkBarEnabled($networkBarEnabled)
    {
        $this->networkBarEnabled = $networkBarEnabled;
    }
}
