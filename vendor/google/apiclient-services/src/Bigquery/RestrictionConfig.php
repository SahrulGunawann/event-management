<?php


namespace Google\Service\Bigquery;

class RestrictionConfig extends \Google\Model
{
  
  public const TYPE_RESTRICTION_TYPE_UNSPECIFIED = 'RESTRICTION_TYPE_UNSPECIFIED';
  
  public const TYPE_RESTRICTED_DATA_EGRESS = 'RESTRICTED_DATA_EGRESS';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(RestrictionConfig::class, 'Google_Service_Bigquery_RestrictionConfig');
