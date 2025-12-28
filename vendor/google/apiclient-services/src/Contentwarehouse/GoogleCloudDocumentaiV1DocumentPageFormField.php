<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageFormField extends \Google\Collection
{
  protected $collection_key = 'valueDetectedLanguages';
  
  public $correctedKeyText;
  
  public $correctedValueText;
  protected $fieldNameType = GoogleCloudDocumentaiV1DocumentPageLayout::class;
  protected $fieldNameDataType = '';
  protected $fieldValueType = GoogleCloudDocumentaiV1DocumentPageLayout::class;
  protected $fieldValueDataType = '';
  protected $nameDetectedLanguagesType = GoogleCloudDocumentaiV1DocumentPageDetectedLanguage::class;
  protected $nameDetectedLanguagesDataType = 'array';
  protected $provenanceType = GoogleCloudDocumentaiV1DocumentProvenance::class;
  protected $provenanceDataType = '';
  protected $valueDetectedLanguagesType = GoogleCloudDocumentaiV1DocumentPageDetectedLanguage::class;
  protected $valueDetectedLanguagesDataType = 'array';
  
  public $valueType;

  
  public function setCorrectedKeyText($correctedKeyText)
  {
    $this->correctedKeyText = $correctedKeyText;
  }
  
  public function getCorrectedKeyText()
  {
    return $this->correctedKeyText;
  }
  
  public function setCorrectedValueText($correctedValueText)
  {
    $this->correctedValueText = $correctedValueText;
  }
  
  public function getCorrectedValueText()
  {
    return $this->correctedValueText;
  }
  
  public function setFieldName(GoogleCloudDocumentaiV1DocumentPageLayout $fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setFieldValue(GoogleCloudDocumentaiV1DocumentPageLayout $fieldValue)
  {
    $this->fieldValue = $fieldValue;
  }
  
  public function getFieldValue()
  {
    return $this->fieldValue;
  }
  
  public function setNameDetectedLanguages($nameDetectedLanguages)
  {
    $this->nameDetectedLanguages = $nameDetectedLanguages;
  }
  
  public function getNameDetectedLanguages()
  {
    return $this->nameDetectedLanguages;
  }
  
  public function setProvenance(GoogleCloudDocumentaiV1DocumentProvenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setValueDetectedLanguages($valueDetectedLanguages)
  {
    $this->valueDetectedLanguages = $valueDetectedLanguages;
  }
  
  public function getValueDetectedLanguages()
  {
    return $this->valueDetectedLanguages;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageFormField::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageFormField');
