<?php


namespace Google\Service\ShoppingContent;

class InputFieldTextInput extends \Google\Model
{
  
  public const TYPE_TEXT_INPUT_TYPE_UNSPECIFIED = 'TEXT_INPUT_TYPE_UNSPECIFIED';
  
  public const TYPE_GENERIC_SHORT_TEXT = 'GENERIC_SHORT_TEXT';
  
  public const TYPE_GENERIC_LONG_TEXT = 'GENERIC_LONG_TEXT';
  protected $additionalInfoType = TextWithTooltip::class;
  protected $additionalInfoDataType = '';
  
  public $ariaLabel;
  
  public $formatInfo;
  
  public $type;

  
  public function setAdditionalInfo(TextWithTooltip $additionalInfo)
  {
    $this->additionalInfo = $additionalInfo;
  }
  
  public function getAdditionalInfo()
  {
    return $this->additionalInfo;
  }
  
  public function setAriaLabel($ariaLabel)
  {
    $this->ariaLabel = $ariaLabel;
  }
  
  public function getAriaLabel()
  {
    return $this->ariaLabel;
  }
  
  public function setFormatInfo($formatInfo)
  {
    $this->formatInfo = $formatInfo;
  }
  
  public function getFormatInfo()
  {
    return $this->formatInfo;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(InputFieldTextInput::class, 'Google_Service_ShoppingContent_InputFieldTextInput');
