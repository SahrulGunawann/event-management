<?php


namespace Google\Service\NetworkServices;

class HttpRouteRouteRule extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $actionType = HttpRouteRouteAction::class;
  protected $actionDataType = '';
  protected $matchesType = HttpRouteRouteMatch::class;
  protected $matchesDataType = 'array';

  
  public function setAction(HttpRouteRouteAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setMatches($matches)
  {
    $this->matches = $matches;
  }
  
  public function getMatches()
  {
    return $this->matches;
  }
}


class_alias(HttpRouteRouteRule::class, 'Google_Service_NetworkServices_HttpRouteRouteRule');
