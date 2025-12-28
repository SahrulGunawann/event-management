<?php


namespace Google\Service\Sheets;

class ChipRun extends \Google\Model
{
  protected $chipType = Chip::class;
  protected $chipDataType = '';
  
  public $startIndex;

  
  public function setChip(Chip $chip)
  {
    $this->chip = $chip;
  }
  
  public function getChip()
  {
    return $this->chip;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(ChipRun::class, 'Google_Service_Sheets_ChipRun');
