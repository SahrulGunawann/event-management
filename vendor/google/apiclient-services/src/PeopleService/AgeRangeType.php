<?php


namespace Google\Service\PeopleService;

class AgeRangeType extends \Google\Model
{
  
  public const AGE_RANGE_AGE_RANGE_UNSPECIFIED = 'AGE_RANGE_UNSPECIFIED';
  
  public const AGE_RANGE_LESS_THAN_EIGHTEEN = 'LESS_THAN_EIGHTEEN';
  
  public const AGE_RANGE_EIGHTEEN_TO_TWENTY = 'EIGHTEEN_TO_TWENTY';
  
  public const AGE_RANGE_TWENTY_ONE_OR_OLDER = 'TWENTY_ONE_OR_OLDER';
  
  public $ageRange;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';

  
  public function setAgeRange($ageRange)
  {
    $this->ageRange = $ageRange;
  }
  
  public function getAgeRange()
  {
    return $this->ageRange;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(AgeRangeType::class, 'Google_Service_PeopleService_AgeRangeType');
