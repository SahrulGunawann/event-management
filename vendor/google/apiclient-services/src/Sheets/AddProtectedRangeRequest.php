<?php


namespace Google\Service\Sheets;

class AddProtectedRangeRequest extends \Google\Model
{
  protected $protectedRangeType = ProtectedRange::class;
  protected $protectedRangeDataType = '';

  
  public function setProtectedRange(ProtectedRange $protectedRange)
  {
    $this->protectedRange = $protectedRange;
  }
  
  public function getProtectedRange()
  {
    return $this->protectedRange;
  }
}


class_alias(AddProtectedRangeRequest::class, 'Google_Service_Sheets_AddProtectedRangeRequest');
