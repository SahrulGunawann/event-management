<?php


namespace Google\Service\Sheets;

class AddNamedRangeResponse extends \Google\Model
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


class_alias(AddNamedRangeResponse::class, 'Google_Service_Sheets_AddNamedRangeResponse');
