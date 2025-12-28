<?php


namespace Google\Service\NetworkServices;

class TcpRouteRouteRule extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $actionType = TcpRouteRouteAction::class;
  protected $actionDataType = '';
  protected $matchesType = TcpRouteRouteMatch::class;
  protected $matchesDataType = 'array';

  
  public function setAction(TcpRouteRouteAction $action)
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


class_alias(TcpRouteRouteRule::class, 'Google_Service_NetworkServices_TcpRouteRouteRule');
