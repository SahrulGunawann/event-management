<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ProcessRequest extends \Google\Model
{
  
  public $fieldMask;
  protected $gcsDocumentType = GoogleCloudDocumentaiV1GcsDocument::class;
  protected $gcsDocumentDataType = '';
  
  public $imagelessMode;
  protected $inlineDocumentType = GoogleCloudDocumentaiV1Document::class;
  protected $inlineDocumentDataType = '';
  
  public $labels;
  protected $processOptionsType = GoogleCloudDocumentaiV1ProcessOptions::class;
  protected $processOptionsDataType = '';
  protected $rawDocumentType = GoogleCloudDocumentaiV1RawDocument::class;
  protected $rawDocumentDataType = '';
  
  public $skipHumanReview;

  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setGcsDocument(GoogleCloudDocumentaiV1GcsDocument $gcsDocument)
  {
    $this->gcsDocument = $gcsDocument;
  }
  
  public function getGcsDocument()
  {
    return $this->gcsDocument;
  }
  
  public function setImagelessMode($imagelessMode)
  {
    $this->imagelessMode = $imagelessMode;
  }
  
  public function getImagelessMode()
  {
    return $this->imagelessMode;
  }
  
  public function setInlineDocument(GoogleCloudDocumentaiV1Document $inlineDocument)
  {
    $this->inlineDocument = $inlineDocument;
  }
  
  public function getInlineDocument()
  {
    return $this->inlineDocument;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setProcessOptions(GoogleCloudDocumentaiV1ProcessOptions $processOptions)
  {
    $this->processOptions = $processOptions;
  }
  
  public function getProcessOptions()
  {
    return $this->processOptions;
  }
  
  public function setRawDocument(GoogleCloudDocumentaiV1RawDocument $rawDocument)
  {
    $this->rawDocument = $rawDocument;
  }
  
  public function getRawDocument()
  {
    return $this->rawDocument;
  }
  
  public function setSkipHumanReview($skipHumanReview)
  {
    $this->skipHumanReview = $skipHumanReview;
  }
  
  public function getSkipHumanReview()
  {
    return $this->skipHumanReview;
  }
}


class_alias(GoogleCloudDocumentaiV1ProcessRequest::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ProcessRequest');
