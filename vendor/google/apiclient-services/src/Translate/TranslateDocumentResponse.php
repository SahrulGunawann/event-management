<?php


namespace Google\Service\Translate;

class TranslateDocumentResponse extends \Google\Model
{
  protected $documentTranslationType = DocumentTranslation::class;
  protected $documentTranslationDataType = '';
  protected $glossaryConfigType = TranslateTextGlossaryConfig::class;
  protected $glossaryConfigDataType = '';
  protected $glossaryDocumentTranslationType = DocumentTranslation::class;
  protected $glossaryDocumentTranslationDataType = '';
  
  public $model;

  
  public function setDocumentTranslation(DocumentTranslation $documentTranslation)
  {
    $this->documentTranslation = $documentTranslation;
  }
  
  public function getDocumentTranslation()
  {
    return $this->documentTranslation;
  }
  
  public function setGlossaryConfig(TranslateTextGlossaryConfig $glossaryConfig)
  {
    $this->glossaryConfig = $glossaryConfig;
  }
  
  public function getGlossaryConfig()
  {
    return $this->glossaryConfig;
  }
  
  public function setGlossaryDocumentTranslation(DocumentTranslation $glossaryDocumentTranslation)
  {
    $this->glossaryDocumentTranslation = $glossaryDocumentTranslation;
  }
  
  public function getGlossaryDocumentTranslation()
  {
    return $this->glossaryDocumentTranslation;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(TranslateDocumentResponse::class, 'Google_Service_Translate_TranslateDocumentResponse');
