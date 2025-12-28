<?php


namespace Google\Service\Walletobjects;

class EventDateTime extends \Google\Model
{
  public const DOORS_OPEN_LABEL_DOORS_OPEN_LABEL_UNSPECIFIED = 'DOORS_OPEN_LABEL_UNSPECIFIED';
  public const DOORS_OPEN_LABEL_DOORS_OPEN = 'DOORS_OPEN';
  
  public const DOORS_OPEN_LABEL_doorsOpen = 'doorsOpen';
  public const DOORS_OPEN_LABEL_GATES_OPEN = 'GATES_OPEN';
  
  public const DOORS_OPEN_LABEL_gatesOpen = 'gatesOpen';
  protected $customDoorsOpenLabelType = LocalizedString::class;
  protected $customDoorsOpenLabelDataType = '';
  
  public $doorsOpen;
  
  public $doorsOpenLabel;
  
  public $end;
  
  public $kind;
  
  public $start;

  
  public function setCustomDoorsOpenLabel(LocalizedString $customDoorsOpenLabel)
  {
    $this->customDoorsOpenLabel = $customDoorsOpenLabel;
  }
  
  public function getCustomDoorsOpenLabel()
  {
    return $this->customDoorsOpenLabel;
  }
  
  public function setDoorsOpen($doorsOpen)
  {
    $this->doorsOpen = $doorsOpen;
  }
  
  public function getDoorsOpen()
  {
    return $this->doorsOpen;
  }
  
  public function setDoorsOpenLabel($doorsOpenLabel)
  {
    $this->doorsOpenLabel = $doorsOpenLabel;
  }
  
  public function getDoorsOpenLabel()
  {
    return $this->doorsOpenLabel;
  }
  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(EventDateTime::class, 'Google_Service_Walletobjects_EventDateTime');
