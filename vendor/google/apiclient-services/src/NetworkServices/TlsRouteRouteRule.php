<?php


namespace Google\Service\NetworkServices;

class TlsRouteRouteRule extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $actionType = TlsRouteRouteAction::class;
  protected $actionDataType = '';
  protected $matchesType = TlsRouteRouteMatch::class;
  protected $matchesDataType = 'array';

  
  public function setAction(TlsRouteRouteAction $action)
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


class_alias(TlsRouteRouteRule::class, 'Google_Service_NetworkServices_TlsRouteRouteRule');
