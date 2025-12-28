<?php


namespace Google\Service\DisplayVideo;

class NegativeKeywordListAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $negativeKeywordListId;

  
  public function setNegativeKeywordListId($negativeKeywordListId)
  {
    $this->negativeKeywordListId = $negativeKeywordListId;
  }
  
  public function getNegativeKeywordListId()
  {
    return $this->negativeKeywordListId;
  }
}


class_alias(NegativeKeywordListAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_NegativeKeywordListAssignedTargetingOptionDetails');
