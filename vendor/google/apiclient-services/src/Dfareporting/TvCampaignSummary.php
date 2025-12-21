<?php


namespace Google\Service\Dfareporting;

class TvCampaignSummary extends \Google\Model
{
  
  public const TYPE_CAMPAIGN_COMPONENT_TYPE_UNSPECIFIED = 'CAMPAIGN_COMPONENT_TYPE_UNSPECIFIED';
  
  public const TYPE_COMPANY = 'COMPANY';
  
  public const TYPE_BRAND = 'BRAND';
  
  public const TYPE_PRODUCT = 'PRODUCT';
  
  public const TYPE_CAMPAIGN = 'CAMPAIGN';
  
  public $endDate;
  
  public $grp;
  
  public $id;
  
  public $impressions;
  
  public $kind;
  
  public $name;
  
  public $spend;
  
  public $startDate;
  
  public $type;

  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setGrp($grp)
  {
    $this->grp = $grp;
  }
  
  public function getGrp()
  {
    return $this->grp;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImpressions($impressions)
  {
    $this->impressions = $impressions;
  }
  
  public function getImpressions()
  {
    return $this->impressions;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  public function setSpend($spend)
  {
    $this->spend = $spend;
  }
  public function getSpend()
  {
    return $this->spend;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(TvCampaignSummary::class, 'Google_Service_Dfareporting_TvCampaignSummary');
