<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelLimits extends \Google\Model
{
  protected $fieldLimitsType = GoogleAppsDriveLabelsV2FieldLimits::class;
  protected $fieldLimitsDataType = '';
  
  public $maxDeletedFields;
  
  public $maxDescriptionLength;
  
  public $maxDraftRevisions;
  
  public $maxFields;
  
  public $maxTitleLength;
  
  public $name;

  
  public function setFieldLimits(GoogleAppsDriveLabelsV2FieldLimits $fieldLimits)
  {
    $this->fieldLimits = $fieldLimits;
  }
  
  public function getFieldLimits()
  {
    return $this->fieldLimits;
  }
  
  public function setMaxDeletedFields($maxDeletedFields)
  {
    $this->maxDeletedFields = $maxDeletedFields;
  }
  
  public function getMaxDeletedFields()
  {
    return $this->maxDeletedFields;
  }
  
  public function setMaxDescriptionLength($maxDescriptionLength)
  {
    $this->maxDescriptionLength = $maxDescriptionLength;
  }
  
  public function getMaxDescriptionLength()
  {
    return $this->maxDescriptionLength;
  }
  
  public function setMaxDraftRevisions($maxDraftRevisions)
  {
    $this->maxDraftRevisions = $maxDraftRevisions;
  }
  
  public function getMaxDraftRevisions()
  {
    return $this->maxDraftRevisions;
  }
  
  public function setMaxFields($maxFields)
  {
    $this->maxFields = $maxFields;
  }
  
  public function getMaxFields()
  {
    return $this->maxFields;
  }
  
  public function setMaxTitleLength($maxTitleLength)
  {
    $this->maxTitleLength = $maxTitleLength;
  }
  
  public function getMaxTitleLength()
  {
    return $this->maxTitleLength;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelLimits::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelLimits');
