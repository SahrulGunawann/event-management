<?php


namespace Google\Service\Dfareporting;

class CampaignCreativeAssociation extends \Google\Model
{
  
  public $creativeId;
  
  public $kind;

  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(CampaignCreativeAssociation::class, 'Google_Service_Dfareporting_CampaignCreativeAssociation');
