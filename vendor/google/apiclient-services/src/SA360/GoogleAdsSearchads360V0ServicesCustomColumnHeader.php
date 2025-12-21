<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesCustomColumnHeader extends \Google\Model
{
  
  public $id;
  
  public $name;
  
  public $referencesMetrics;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReferencesMetrics($referencesMetrics)
  {
    $this->referencesMetrics = $referencesMetrics;
  }
  
  public function getReferencesMetrics()
  {
    return $this->referencesMetrics;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesCustomColumnHeader::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesCustomColumnHeader');
