<?php


namespace Google\Service\ShoppingContent;

class InapplicabilityDetails extends \Google\Model
{
  
  public $inapplicableCount;
  
  public $inapplicableReason;

  
  public function setInapplicableCount($inapplicableCount)
  {
    $this->inapplicableCount = $inapplicableCount;
  }
  
  public function getInapplicableCount()
  {
    return $this->inapplicableCount;
  }
  
  public function setInapplicableReason($inapplicableReason)
  {
    $this->inapplicableReason = $inapplicableReason;
  }
  
  public function getInapplicableReason()
  {
    return $this->inapplicableReason;
  }
}


class_alias(InapplicabilityDetails::class, 'Google_Service_ShoppingContent_InapplicabilityDetails');
