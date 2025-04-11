<?php

namespace Drupal\poll_private\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

class RouteSubscriber extends RouteSubscriberBase {
  
  protected function alterRoutes(RouteCollection $collection) {
    if ($route = $collection->get('entity.poll.canonical')) {
      $route->setDefault('_controller', '\Drupal\poll_private\Controller\PollPrivateViewController::view');
    }
  }
}