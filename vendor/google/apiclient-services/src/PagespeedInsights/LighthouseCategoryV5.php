<?php


namespace Google\Service\PagespeedInsights;

class LighthouseCategoryV5 extends \Google\Collection
{
  protected $collection_key = 'auditRefs';
  protected $auditRefsType = AuditRefs::class;
  protected $auditRefsDataType = 'array';
  
  public $description;
  
  public $id;
  
  public $manualDescription;
  
  public $score;
  
  public $title;

  
  public function setAuditRefs($auditRefs)
  {
    $this->auditRefs = $auditRefs;
  }
  
  public function getAuditRefs()
  {
    return $this->auditRefs;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setManualDescription($manualDescription)
  {
    $this->manualDescription = $manualDescription;
  }
  
  public function getManualDescription()
  {
    return $this->manualDescription;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(LighthouseCategoryV5::class, 'Google_Service_PagespeedInsights_LighthouseCategoryV5');
