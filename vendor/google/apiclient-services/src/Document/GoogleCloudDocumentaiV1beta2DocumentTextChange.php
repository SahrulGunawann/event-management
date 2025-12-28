<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentTextChange extends \Google\Collection
{
  protected $collection_key = 'provenance';
  
  public $changedText;
  protected $provenanceType = GoogleCloudDocumentaiV1beta2DocumentProvenance::class;
  protected $provenanceDataType = 'array';
  protected $textAnchorType = GoogleCloudDocumentaiV1beta2DocumentTextAnchor::class;
  protected $textAnchorDataType = '';

  
  public function setChangedText($changedText)
  {
    $this->changedText = $changedText;
  }
  
  public function getChangedText()
  {
    return $this->changedText;
  }
  
  public function setProvenance($provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setTextAnchor(GoogleCloudDocumentaiV1beta2DocumentTextAnchor $textAnchor)
  {
    $this->textAnchor = $textAnchor;
  }
  
  public function getTextAnchor()
  {
    return $this->textAnchor;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentTextChange::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentTextChange');
