<?php


namespace Google\Service\Sheets;

class AddProtectedRangeResponse extends \Google\Model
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


class_alias(AddProtectedRangeResponse::class, 'Google_Service_Sheets_AddProtectedRangeResponse');
