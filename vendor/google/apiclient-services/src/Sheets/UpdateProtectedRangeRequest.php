<?php


namespace Google\Service\Sheets;

class UpdateProtectedRangeRequest extends \Google\Model
{
  
  public $fields;
  protected $protectedRangeType = ProtectedRange::class;
  protected $protectedRangeDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setProtectedRange(ProtectedRange $protectedRange)
  {
    $this->protectedRange = $protectedRange;
  }
  
  public function getProtectedRange()
  {
    return $this->protectedRange;
  }
}


class_alias(UpdateProtectedRangeRequest::class, 'Google_Service_Sheets_UpdateProtectedRangeRequest');
