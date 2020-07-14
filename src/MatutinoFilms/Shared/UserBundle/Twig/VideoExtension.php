<?php
namespace MatutinoFilms\UserBundle\Twig;

use Kayue\EssenceBundle\Essence\Essence;
use MatutinoFilms\SystemBundle\MetaData\VideoSourceMetaData;
use MatutinoFilms\SystemBundle\MetaData\VideoTypeMetaData;
use MatutinoFilms\UserBundle\Entity\Video;
use Twig_Environment;

/**
 * Class VideoExtension
 * @package MatutinoFilms\UserBundle\Twig
 */
class VideoExtension extends \Twig_Extension
{
    /*
    public function getFilters()
    {
        return array(
            new \Twig_SimpleFilter('get_director_name', array($this, 'getDirectorName')),
        );
    }
*/
    private $oEmbed = null;

    public function __construct(Essence $oEmbed)
    {
        $this->oEmbed = $oEmbed;
    }

    /**
     * @return array
     */
    public function getFunctions()
    {
        return array(
            new \Twig_SimpleFunction('get_video_url', [$this, 'getVideoUrl'], ['is_safe' => ['html']]),
            new \Twig_SimpleFunction(
                'get_video_plugin',
                [
                    $this,
                    'getVideoPlugin'
                ], [
                    'is_safe' => ['html'],
                    'needs_environment' => true
                ]),
            new \Twig_SimpleFunction(
                'get_video_link',
                [
                    $this,
                    'getVideoLink'
                ], [
                    'is_safe' => ['html'],
                    'needs_environment' => true
                ]),
        );
    }

    public function getVideoUrl(Video $video)
    {
        switch($video->getType()) {
            case VideoTypeMetaData::VIDEO_TYPE_IMAGE:
                return '/img/videos/' . $video->getImage();
                break;
            case VideoTypeMetaData::VIDEO_TYPE_IMDB:
                #$url = 'http://www.imdb.com/video/imdb/' . $video->getCode() . '/imdb/embed?autoplay=false&width=390&height=190';
                #$url = 'http://m.imdb.com/videoplayer/' . $video->getCode();
                $url = 'http://www.imdb.com/videoplayer/' . $video->getCode();
               # $url = 'https://www.imdb.com/video/imdb/' . $video->getCode() . '/imdb/embed?autoplay=false&width=390&height=190';
                #$url = 'http://www.imdb.com/title/' . $video->getImdb() . '/?ref_=nm_knf_i1';
                #$url = 'http://www.imdb.com/title/' . $video->getImdb() . '/videoplayer/' . $video->getCode() . '/';
                return $url;
                break;
            case VideoTypeMetaData::VIDEO_TYPE_VIMEO:
                $url = 'https://vimeo.com/' . $video->getCode();
                #$url = 'https://player.vimeo.com/video/' . $video.getCode() . '?autoplay=&amp;portrait=0&amp;title=0&amp;byline=0';
                #return '<iframe class="img-thumbnail img-fluid" allowfullscreen="" frameborder="0" src="https://player.vimeo.com/video/' . $video.getCode() . '?autoplay=&amp;portrait=0&amp;title=0&amp;byline=0"></iframe>';
                return $url;
                break;
            case VideoTypeMetaData::VIDEO_TYPE_YOUTUBE:
            default:
                return null;
                break;
        }

    }

    public function getVideoLink(Twig_Environment $env, Video $video)
    {
        switch($video->getLink()) {

            case 'source':
                switch($video->getSource()) {
                    case 'imdb':
                        return $env->render( "views/template/partials/video/link.html.twig", [
                            'type' => 'imdb',
                            'url' => 'http://www.imdb.com/title/' . $video->getLinkCode(),
                            'icon' => 'imdb'
                        ]);
                        break;
                        break;
                    case 'youtube':
                        break;
                    case 'tmbd':
                        return $env->render( "views/template/partials/video/link.html.twig", [
                            'type' => 'tmdb',
                            'url' => 'https://www.themoviedb.org/movie/' . $video->getLinkCode(),
                            'icon' => 'tmdb'
                        ]);
                        break;
                }
                break;
            case 'link':
                switch($video->getLinkType()) {
                    case 'imdb':
                        return $env->render( "views/template/partials/video/link.html.twig", [
                            'type' => 'imdb',
                            'url' => 'http://www.imdb.com/title/' . $video->getLinkCode(),
                            'icon' => 'imdb'
                        ]);
                        break;
                        break;
                    case 'youtube':
                    case 'tmbd':
                        break;
                }
                break;
            case 'none':
                return '';
                break;

        }
    }

    public function getVideoPlugin(Twig_Environment $env, Video $video)
    {
        $url = null;

        switch($video->getType())
        {
            case VideoTypeMetaData::VIDEO_TYPE_IMAGE:
                return '<img class="img-thumbnail img-fluid" src="/img/videos/' . $video->getImage() . '" />';
                break;

            case VideoTypeMetaData::VIDEO_TYPE_VIDEO:

                switch ($video->getPlugin())
                {

                    case VideoSourceMetaData::VIDEO_TYPE_YOUTUBE:

                        $plugin = $video->getPlugin();
                        $url = 'https://www.youtube.com/watch?v=' . $video->getCode();
                        $type = 'video/' . $plugin;

                        $parameters = [
                            'container' => [
                                'height' => '200px',
                                'width' => '350px',
                            ],
                            'id' => $video->getId() . '-' . $video->getSlug(),
                            'height' => '100%',
                            'width' => '100%',
                            'controls' => true,
                            'preload' => 'auto',
                            'poster' => '/img/videos/' . $video->getImage(),
                            'url' => $url,
                            'type' => $type,
                            'data' => json_encode([
                                'techOrder' => [
                                    $plugin
                                ],
                                'sources' => [
                                    [
                                        'type' => $type,
                                        'src' => $url
                                    ]
                                ]
                            ])
                        ];
                        break;

                    case VideoSourceMetaData::VIDEO_TYPE_VIMEO:

                        $plugin = 'vimeo';
                        $url = 'https://vimeo.com/' . $video->getCode();
                        $type = 'video/' . $plugin;

                        $parameters = [
                            'container' => [
                                'height' => '200px',
                                'width' => '350px',
                            ],
                            'id' => $video->getId() . '-' . $video->getSlug(),
                            'height' => '100%',
                            'width' => '100%',
                            'controls' => true,
                            'preload' => 'auto',
                            'poster' => '/img/videos/' . $video->getImage(),
                            'url' => $url,
                            'type' => $type,
                            'data' => json_encode([
                                'techOrder' => [
                                    $plugin
                                ],
                                'sources' => [
                                    [
                                        'type' => $type,
                                        'src' => $url
                                    ]
                                ]
                            ])
                        ];



                        break;

                    case VideoSourceMetaData::VIDEO_TYPE_MP4:

                        $plugin = 'mp4';
                        $url = $video->getCode();
                        $type = 'video/' . $plugin;

                        $parameters = [
                            'container' => [
                                'height' => '200px',
                                'width' => '350px',
                            ],
                            'id' => $video->getId() . '-' . $video->getSlug(),
                            'height' => '100%',
                            'width' => '100%',
                            'controls' => true,
                            'preload' => 'auto',
                            'poster' => '/img/videos/' . $video->getImage(),
                            'url' => $url,
                            'type' => $type,
                            'data' => json_encode([
                                'sources' => [
                                    [
                                        'type' => $type,
                                        'src' => $url
                                    ]
                                ]
                            ])
                        ];
                        break;

                    case VideoSourceMetaData::VIDEO_TYPE_IMDB:

                        $plugin = 'imdb';
                        $url = $video->getCode();
                        $type = 'video/' . $plugin;

                        $parameters = [
                            'container' => [
                                'height' => '200px',
                                'width' => '350px',
                            ],
                            'id' => $video->getId() . '-' . $video->getSlug(),
                            'height' => '100%',
                            'width' => '100%',
                            'controls' => true,
                            'preload' => 'auto',
                            'poster' => '/img/videos/' . $video->getImage(),
                            'url' => $url,
                            'type' => $type,
                            'data' => json_encode([
                                'sources' => [
                                    [
                                        'type' => $type,
                                        'src' => $url
                                    ]
                                ]
                            ])
                        ];

                        return $env->render( 'views/template/partials/video/video.imdb.html.twig', $parameters);

                        break;
                }

                #dump($parameters);

                return $env->render( 'views/template/partials/video/video.html.twig', $parameters);
                break;
        }




        //$media->title; // return the video title "Bill Hicks - Revelations (1993)"
    }

    /**
     * @return string
     */
    public function getName()
    {
        return 'video_extension';
    }
}