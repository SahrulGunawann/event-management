<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageCardCardAction extends \Google\Model
{
  
  public $actionLabel;
  protected $onClickType = AppsDynamiteStorageOnClick::class;
  protected $onClickDataType = '';

  
  public function setActionLabel($actionLabel)
  {
    $this->actionLabel = $actionLabel;
  }
  
  public function getActionLabel()
  {
    return $this->actionLabel;
  }
  
  public function setOnClick(AppsDynamiteStorageOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(AppsDynamiteStorageCardCardAction::class, 'Google_Service_CloudSearch_AppsDynamiteStorageCardCardAction');
