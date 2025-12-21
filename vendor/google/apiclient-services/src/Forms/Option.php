<?php


namespace Google\Service\Forms;

class Option extends \Google\Model
{
  
  public const GO_TO_ACTION_GO_TO_ACTION_UNSPECIFIED = 'GO_TO_ACTION_UNSPECIFIED';
  
  public const GO_TO_ACTION_NEXT_SECTION = 'NEXT_SECTION';
  
  public const GO_TO_ACTION_RESTART_FORM = 'RESTART_FORM';
  
  public const GO_TO_ACTION_SUBMIT_FORM = 'SUBMIT_FORM';
  
  public $goToAction;
  
  public $goToSectionId;
  protected $imageType = Image::class;
  protected $imageDataType = '';
  
  public $isOther;
  
  public $value;

  
  public function setGoToAction($goToAction)
  {
    $this->goToAction = $goToAction;
  }
  
  public function getGoToAction()
  {
    return $this->goToAction;
  }
  
  public function setGoToSectionId($goToSectionId)
  {
    $this->goToSectionId = $goToSectionId;
  }
  
  public function getGoToSectionId()
  {
    return $this->goToSectionId;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setIsOther($isOther)
  {
    $this->isOther = $isOther;
  }
  
  public function getIsOther()
  {
    return $this->isOther;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Option::class, 'Google_Service_Forms_Option');
