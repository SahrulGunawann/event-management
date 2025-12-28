<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ImageTransformation extends \Google\Model
{
  protected $allInfoTypesType = GooglePrivacyDlpV2AllInfoTypes::class;
  protected $allInfoTypesDataType = '';
  protected $allTextType = GooglePrivacyDlpV2AllText::class;
  protected $allTextDataType = '';
  protected $redactionColorType = GooglePrivacyDlpV2Color::class;
  protected $redactionColorDataType = '';
  protected $selectedInfoTypesType = GooglePrivacyDlpV2SelectedInfoTypes::class;
  protected $selectedInfoTypesDataType = '';

  
  public function setAllInfoTypes(GooglePrivacyDlpV2AllInfoTypes $allInfoTypes)
  {
    $this->allInfoTypes = $allInfoTypes;
  }
  
  public function getAllInfoTypes()
  {
    return $this->allInfoTypes;
  }
  
  public function setAllText(GooglePrivacyDlpV2AllText $allText)
  {
    $this->allText = $allText;
  }
  
  public function getAllText()
  {
    return $this->allText;
  }
  
  public function setRedactionColor(GooglePrivacyDlpV2Color $redactionColor)
  {
    $this->redactionColor = $redactionColor;
  }
  
  public function getRedactionColor()
  {
    return $this->redactionColor;
  }
  
  public function setSelectedInfoTypes(GooglePrivacyDlpV2SelectedInfoTypes $selectedInfoTypes)
  {
    $this->selectedInfoTypes = $selectedInfoTypes;
  }
  
  public function getSelectedInfoTypes()
  {
    return $this->selectedInfoTypes;
  }
}


class_alias(GooglePrivacyDlpV2ImageTransformation::class, 'Google_Service_DLP_GooglePrivacyDlpV2ImageTransformation');
