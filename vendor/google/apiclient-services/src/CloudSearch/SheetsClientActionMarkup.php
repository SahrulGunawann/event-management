<?php


namespace Google\Service\CloudSearch;

class SheetsClientActionMarkup extends \Google\Model
{
  protected $customFunctionReturnValueMarkupType = CustomFunctionReturnValueMarkup::class;
  protected $customFunctionReturnValueMarkupDataType = '';

  
  public function setCustomFunctionReturnValueMarkup(CustomFunctionReturnValueMarkup $customFunctionReturnValueMarkup)
  {
    $this->customFunctionReturnValueMarkup = $customFunctionReturnValueMarkup;
  }
  
  public function getCustomFunctionReturnValueMarkup()
  {
    return $this->customFunctionReturnValueMarkup;
  }
}


class_alias(SheetsClientActionMarkup::class, 'Google_Service_CloudSearch_SheetsClientActionMarkup');
