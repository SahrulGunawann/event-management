<?php


namespace Google\Service\Sheets;

class AddNamedRangeRequest extends \Google\Model
{
  protected $namedRangeType = NamedRange::class;
  protected $namedRangeDataType = '';

  
  public function setNamedRange(NamedRange $namedRange)
  {
    $this->namedRange = $namedRange;
  }
  
  public function getNamedRange()
  {
    return $this->namedRange;
  }
}


class_alias(AddNamedRangeRequest::class, 'Google_Service_Sheets_AddNamedRangeRequest');
