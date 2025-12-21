<?php


namespace Google\Service\Appengine;

class ListIngressRulesResponse extends \Google\Collection
{
  protected $collection_key = 'ingressRules';
  protected $ingressRulesType = FirewallRule::class;
  protected $ingressRulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setIngressRules($ingressRules)
  {
    $this->ingressRules = $ingressRules;
  }
  
  public function getIngressRules()
  {
    return $this->ingressRules;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListIngressRulesResponse::class, 'Google_Service_Appengine_ListIngressRulesResponse');
