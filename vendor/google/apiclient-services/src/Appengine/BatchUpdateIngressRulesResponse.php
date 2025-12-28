<?php


namespace Google\Service\Appengine;

class BatchUpdateIngressRulesResponse extends \Google\Collection
{
  protected $collection_key = 'ingressRules';
  protected $ingressRulesType = FirewallRule::class;
  protected $ingressRulesDataType = 'array';

  
  public function setIngressRules($ingressRules)
  {
    $this->ingressRules = $ingressRules;
  }
  
  public function getIngressRules()
  {
    return $this->ingressRules;
  }
}


class_alias(BatchUpdateIngressRulesResponse::class, 'Google_Service_Appengine_BatchUpdateIngressRulesResponse');
