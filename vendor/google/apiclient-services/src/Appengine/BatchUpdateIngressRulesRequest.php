<?php


namespace Google\Service\Appengine;

class BatchUpdateIngressRulesRequest extends \Google\Collection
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


class_alias(BatchUpdateIngressRulesRequest::class, 'Google_Service_Appengine_BatchUpdateIngressRulesRequest');
