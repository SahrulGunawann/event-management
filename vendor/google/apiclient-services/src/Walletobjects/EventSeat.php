<?php


namespace Google\Service\Walletobjects;

class EventSeat extends \Google\Model
{
  protected $gateType = LocalizedString::class;
  protected $gateDataType = '';
  
  public $kind;
  protected $rowType = LocalizedString::class;
  protected $rowDataType = '';
  protected $seatType = LocalizedString::class;
  protected $seatDataType = '';
  protected $sectionType = LocalizedString::class;
  protected $sectionDataType = '';

  
  public function setGate(LocalizedString $gate)
  {
    $this->gate = $gate;
  }
  
  public function getGate()
  {
    return $this->gate;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRow(LocalizedString $row)
  {
    $this->row = $row;
  }
  
  public function getRow()
  {
    return $this->row;
  }
  
  public function setSeat(LocalizedString $seat)
  {
    $this->seat = $seat;
  }
  
  public function getSeat()
  {
    return $this->seat;
  }
  
  public function setSection(LocalizedString $section)
  {
    $this->section = $section;
  }
  
  public function getSection()
  {
    return $this->section;
  }
}


class_alias(EventSeat::class, 'Google_Service_Walletobjects_EventSeat');
