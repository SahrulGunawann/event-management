<?php


namespace Google\Service\Sheets;

class UpdateNamedRangeRequest extends \Google\Model
{
  
  public $fields;
  protected $namedRangeType = NamedRange::class;
  protected $namedRangeDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setNamedRange(NamedRange $namedRange)
  {
    $this->namedRange = $namedRange;
  }
  
  public function getNamedRange()
  {
    return $this->namedRange;
  }
}


class_alias(UpdateNamedRangeRequest::class, 'Google_Service_Sheets_UpdateNamedRangeRequest');
