<?php


namespace Google\Service\PagespeedInsights;

class AuditRefs extends \Google\Collection
{
  protected $collection_key = 'relevantAudits';
  
  public $acronym;
  
  public $group;
  
  public $id;
  
  public $relevantAudits;
  
  public $weight;

  
  public function setAcronym($acronym)
  {
    $this->acronym = $acronym;
  }
  
  public function getAcronym()
  {
    return $this->acronym;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setRelevantAudits($relevantAudits)
  {
    $this->relevantAudits = $relevantAudits;
  }
  
  public function getRelevantAudits()
  {
    return $this->relevantAudits;
  }
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(AuditRefs::class, 'Google_Service_PagespeedInsights_AuditRefs');
