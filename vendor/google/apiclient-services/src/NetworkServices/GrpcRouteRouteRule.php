<?php


namespace Google\Service\NetworkServices;

class GrpcRouteRouteRule extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $actionType = GrpcRouteRouteAction::class;
  protected $actionDataType = '';
  protected $matchesType = GrpcRouteRouteMatch::class;
  protected $matchesDataType = 'array';

  
  public function setAction(GrpcRouteRouteAction $action)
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


class_alias(GrpcRouteRouteRule::class, 'Google_Service_NetworkServices_GrpcRouteRouteRule');
