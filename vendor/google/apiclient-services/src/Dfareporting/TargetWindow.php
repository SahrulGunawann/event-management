<?php


namespace Google\Service\Dfareporting;

class TargetWindow extends \Google\Model
{
  
  public const TARGET_WINDOW_OPTION_NEW_WINDOW = 'NEW_WINDOW';
  
  public const TARGET_WINDOW_OPTION_CURRENT_WINDOW = 'CURRENT_WINDOW';
  
  public const TARGET_WINDOW_OPTION_CUSTOM = 'CUSTOM';
  
  public $customHtml;
  
  public $targetWindowOption;

  
  public function setCustomHtml($customHtml)
  {
    $this->customHtml = $customHtml;
  }
  
  public function getCustomHtml()
  {
    return $this->customHtml;
  }
  
  public function setTargetWindowOption($targetWindowOption)
  {
    $this->targetWindowOption = $targetWindowOption;
  }
  
  public function getTargetWindowOption()
  {
    return $this->targetWindowOption;
  }
}


class_alias(TargetWindow::class, 'Google_Service_Dfareporting_TargetWindow');
