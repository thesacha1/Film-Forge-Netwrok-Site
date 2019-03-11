<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\ProjectBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use MatutinoFilms\UserBundle\Entity\User;

/**
 * @ORM\Entity(repositoryClass="Gedmo\Sortable\Entity\Repository\SortableRepository")
 * @ORM\Table(
 *     name="project_actor"
 * )
 */
class ProjectActor
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;


    /**
     * @Gedmo\SortableGroup
     * @ORM\ManyToOne(targetEntity="MatutinoFilms\ProjectBundle\Entity\Project", inversedBy="actors2")
     * @ORM\JoinColumn(name="project_id", referencedColumnName="id", nullable=FALSE, onDelete="SET NULL")
     */
    protected $project;

    /**
     * @ORM\ManyToOne(targetEntity="MatutinoFilms\UserBundle\Entity\User", inversedBy="actor2Projects")
     * @ORM\JoinColumn(name="user_id", referencedColumnName="id", nullable=FALSE)
     */
    protected $user;

    /**
     * @Gedmo\SortablePosition
     * @ORM\Column(name="position", type="integer", nullable=true)
     */
    protected $position;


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

    public function __toString()
    {
        return (string) (true === is_null($this->user) ? '' : $this->user->getUsername());
    }

    public function getId()
    {
        return $this->id;
    }

    public function getProject()
    {
        return $this->project;
    }

    public function setProject(Project $project = null)
    {
        $this->project = $project;
        return $this;
    }

    public function getUser()
    {
        return $this->user;
    }

    public function setUser(User $user = null)
    {
        $this->user = $user;
        return $this;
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
}
