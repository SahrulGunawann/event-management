<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCardCardAction extends \Google\Model
{
  
  public $actionLabel;
  protected $onClickType = AppsDynamiteSharedOnClick::class;
  protected $onClickDataType = '';
  public $onClick;

  
  public function setActionLabel($actionLabel)
  {
    $this->actionLabel = $actionLabel;
  }
  
  public function getActionLabel()
  {
    return $this->actionLabel;
  }
  
  public function setOnClick(AppsDynamiteSharedOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(AppsDynamiteSharedCardCardAction::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCardCardAction');
