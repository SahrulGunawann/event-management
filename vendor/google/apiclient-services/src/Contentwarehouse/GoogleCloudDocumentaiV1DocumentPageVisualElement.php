<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageVisualElement extends \Google\Collection
{
  protected $collection_key = 'detectedLanguages';
  protected $detectedLanguagesType = GoogleCloudDocumentaiV1DocumentPageDetectedLanguage::class;
  protected $detectedLanguagesDataType = 'array';
  protected $layoutType = GoogleCloudDocumentaiV1DocumentPageLayout::class;
  protected $layoutDataType = '';
  
  public $type;

  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
  
  public function setLayout(GoogleCloudDocumentaiV1DocumentPageLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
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


class_alias(GoogleCloudDocumentaiV1DocumentPageVisualElement::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageVisualElement');
