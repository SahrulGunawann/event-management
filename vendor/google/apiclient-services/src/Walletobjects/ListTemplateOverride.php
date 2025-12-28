<?php


namespace Google\Service\Walletobjects;

class ListTemplateOverride extends \Google\Model
{
  protected $firstRowOptionType = FirstRowOption::class;
  protected $firstRowOptionDataType = '';
  protected $secondRowOptionType = FieldSelector::class;
  protected $secondRowOptionDataType = '';
  protected $thirdRowOptionType = FieldSelector::class;
  protected $thirdRowOptionDataType = '';

  
  public function setFirstRowOption(FirstRowOption $firstRowOption)
  {
    $this->firstRowOption = $firstRowOption;
  }
  
  public function getFirstRowOption()
  {
    return $this->firstRowOption;
  }
  
  public function setSecondRowOption(FieldSelector $secondRowOption)
  {
    $this->secondRowOption = $secondRowOption;
  }
  
  public function getSecondRowOption()
  {
    return $this->secondRowOption;
  }
  
  public function setThirdRowOption(FieldSelector $thirdRowOption)
  {
    $this->thirdRowOption = $thirdRowOption;
  }
  
  public function getThirdRowOption()
  {
    return $this->thirdRowOption;
  }
}


class_alias(ListTemplateOverride::class, 'Google_Service_Walletobjects_ListTemplateOverride');
