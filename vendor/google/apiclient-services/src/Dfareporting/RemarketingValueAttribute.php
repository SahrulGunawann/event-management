<?php


namespace Google\Service\Dfareporting;

class RemarketingValueAttribute extends \Google\Collection
{
  protected $collection_key = 'userAttributeIds';
  
  public $fieldId;
  
  public $userAttributeIds;

  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setUserAttributeIds($userAttributeIds)
  {
    $this->userAttributeIds = $userAttributeIds;
  }
  
  public function getUserAttributeIds()
  {
    return $this->userAttributeIds;
  }
}


class_alias(RemarketingValueAttribute::class, 'Google_Service_Dfareporting_RemarketingValueAttribute');
