<?php


namespace Google\Service\Testing;

class DeviceIpBlock extends \Google\Model
{
  
  public const FORM_DEVICE_FORM_UNSPECIFIED = 'DEVICE_FORM_UNSPECIFIED';
  
  public const FORM_VIRTUAL = 'VIRTUAL';
  
  public const FORM_PHYSICAL = 'PHYSICAL';
  
  public const FORM_EMULATOR = 'EMULATOR';
  protected $addedDateType = Date::class;
  protected $addedDateDataType = '';
  
  public $block;
  
  public $form;

  
  public function setAddedDate(Date $addedDate)
  {
    $this->addedDate = $addedDate;
  }
  
  public function getAddedDate()
  {
    return $this->addedDate;
  }
  
  public function setBlock($block)
  {
    $this->block = $block;
  }
  
  public function getBlock()
  {
    return $this->block;
  }
  
  public function setForm($form)
  {
    $this->form = $form;
  }
  
  public function getForm()
  {
    return $this->form;
  }
}


class_alias(DeviceIpBlock::class, 'Google_Service_Testing_DeviceIpBlock');
