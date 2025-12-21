<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentTextChange extends \Google\Collection
{
  protected $collection_key = 'provenance';
  
  public $changedText;
  protected $provenanceType = GoogleCloudDocumentaiV1DocumentProvenance::class;
  protected $provenanceDataType = 'array';
  protected $textAnchorType = GoogleCloudDocumentaiV1DocumentTextAnchor::class;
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
  
  public function setTextAnchor(GoogleCloudDocumentaiV1DocumentTextAnchor $textAnchor)
  {
    $this->textAnchor = $textAnchor;
  }
  
  public function getTextAnchor()
  {
    return $this->textAnchor;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentTextChange::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentTextChange');
