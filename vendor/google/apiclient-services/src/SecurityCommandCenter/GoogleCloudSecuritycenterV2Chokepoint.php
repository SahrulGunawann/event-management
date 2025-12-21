<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Chokepoint extends \Google\Collection
{
  protected $collection_key = 'relatedFindings';
  
  public $relatedFindings;

  
  public function setRelatedFindings($relatedFindings)
  {
    $this->relatedFindings = $relatedFindings;
  }
  
  public function getRelatedFindings()
  {
    return $this->relatedFindings;
  }
}


class_alias(GoogleCloudSecuritycenterV2Chokepoint::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Chokepoint');
