<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentEntity extends \Google\Collection
{
  protected $collection_key = 'properties';
  
  public $confidence;
  
  public $id;
  
  public $mentionId;
  
  public $mentionText;
  protected $normalizedValueType = GoogleCloudDocumentaiV1beta1DocumentEntityNormalizedValue::class;
  protected $normalizedValueDataType = '';
  protected $pageAnchorType = GoogleCloudDocumentaiV1beta1DocumentPageAnchor::class;
  protected $pageAnchorDataType = '';
  protected $propertiesType = GoogleCloudDocumentaiV1beta1DocumentEntity::class;
  protected $propertiesDataType = 'array';
  protected $provenanceType = GoogleCloudDocumentaiV1beta1DocumentProvenance::class;
  protected $provenanceDataType = '';
  
  public $redacted;
  protected $textAnchorType = GoogleCloudDocumentaiV1beta1DocumentTextAnchor::class;
  protected $textAnchorDataType = '';
  
  public $type;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMentionId($mentionId)
  {
    $this->mentionId = $mentionId;
  }
  
  public function getMentionId()
  {
    return $this->mentionId;
  }
  
  public function setMentionText($mentionText)
  {
    $this->mentionText = $mentionText;
  }
  
  public function getMentionText()
  {
    return $this->mentionText;
  }
  
  public function setNormalizedValue(GoogleCloudDocumentaiV1beta1DocumentEntityNormalizedValue $normalizedValue)
  {
    $this->normalizedValue = $normalizedValue;
  }
  
  public function getNormalizedValue()
  {
    return $this->normalizedValue;
  }
  
  public function setPageAnchor(GoogleCloudDocumentaiV1beta1DocumentPageAnchor $pageAnchor)
  {
    $this->pageAnchor = $pageAnchor;
  }
  
  public function getPageAnchor()
  {
    return $this->pageAnchor;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setProvenance(GoogleCloudDocumentaiV1beta1DocumentProvenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setRedacted($redacted)
  {
    $this->redacted = $redacted;
  }
  
  public function getRedacted()
  {
    return $this->redacted;
  }
  
  public function setTextAnchor(GoogleCloudDocumentaiV1beta1DocumentTextAnchor $textAnchor)
  {
    $this->textAnchor = $textAnchor;
  }
  
  public function getTextAnchor()
  {
    return $this->textAnchor;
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


class_alias(GoogleCloudDocumentaiV1beta1DocumentEntity::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentEntity');
