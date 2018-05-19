<?php
namespace MatutinoFilms\AdminBundle\EventListener;

use Avanzu\AdminThemeBundle\Event\SidebarMenuEvent;
use Avanzu\AdminThemeBundle\Model\MenuItemModel;
use Symfony\Component\HttpFoundation\Request;

class MenuItemListListener {

    // ...

    public function onSetupMenu(SidebarMenuEvent $event) {

        $request = $event->getRequest();

        foreach ($this->getMenu($request) as $item) {
            $event->addItem($item);
        }

    }

    protected function getMenu(Request $request) {
        // Build your menu here by constructing a MenuItemModel array
        $menuItems = array(
            $dashboard = new MenuItemModel('dashboard', 'Dashboard', 'sonata_admin_dashboard', [], 'fa fa-home'),
            $site = new MenuItemModel('site', 'Site', false, [], 'fa fa-cogs'),
            $user = new MenuItemModel('user', 'Users', false, [], 'fa fa-address-book-o'),
            $project = new MenuItemModel('project', 'Projects', 'project_list', [], 'fa fa-folder-open-o'),
            $video = new MenuItemModel('video', 'Video', 'video_list', [], 'fa fa-film'),
            $document = new MenuItemModel('document', 'Documents', 'document_list', [], 'fa fa-file'),
            $category = new MenuItemModel('category', 'Categories', false, [], 'fa fa-list'),
        );

        // Site
        $site->addChild(new MenuItemModel('site_edit', 'Details', 'site_edit', ['id' => 1], 'fa fa-cog'));
        #$site->addChild(new MenuItemModel('template_list', 'Templates', 'site_template_list', [], 'fa fa-eye'));

        // Users
        $user->addChild(new MenuItemModel('user_list', 'Users', 'user_list', [], 'fa fa-user-circle-o'));
        $user->addChild(new MenuItemModel('group_list', 'Groups', 'group_list', [], 'fa fa-users'));

        // Project Options
        #$category->addChild(new MenuItemModel('project_option_list', 'Project List', 'project_list_list', [], 'fa fa-list-ol'));
        $category->addChild(new MenuItemModel('project_status', 'Project Status', 'project_status_list', [], 'fa fa-question'));
        #$category->addChild(new MenuItemModel('project_option_template', 'Project Template', 'project_template_list', [], 'fa fa-eye'));


        #$category->addChild(new MenuItemModel('video_list', 'Video List', 'video_list_list', [], 'fa fa-list-ol'));
        $category->addChild(new MenuItemModel('project_audience', 'Video Audience', 'project_audience_list', [], 'fa fa-users'));
        $category->addChild(new MenuItemModel('project_format', 'Video Format', 'project_format_list', [], 'fa fa-file-video-o'));
        $category->addChild(new MenuItemModel('project_genre', 'Video Genre', 'project_genre_list', [], 'fa fa-video-camera'));

        $category->addChild(new MenuItemModel('document_type', 'Document Type', 'document_type_list', [], 'fa fa-file-o'));


        return $this->activateByRoute($request->get('_route'), $menuItems);
    }

    protected function activateByRoute($route, $items) {

        foreach($items as $item) {
            if($item->hasChildren()) {
                $this->activateByRoute($route, $item->getChildren());
            }
            else {
                if($item->getRoute() == $route) {
                    $item->setIsActive(true);
                }
            }
        }

        return $items;
    }

}