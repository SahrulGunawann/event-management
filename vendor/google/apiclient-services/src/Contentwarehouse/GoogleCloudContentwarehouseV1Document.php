<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1Document extends \Google\Collection
{
  
  public const CONTENT_CATEGORY_CONTENT_CATEGORY_UNSPECIFIED = 'CONTENT_CATEGORY_UNSPECIFIED';
  
  public const CONTENT_CATEGORY_CONTENT_CATEGORY_IMAGE = 'CONTENT_CATEGORY_IMAGE';
  
  public const CONTENT_CATEGORY_CONTENT_CATEGORY_AUDIO = 'CONTENT_CATEGORY_AUDIO';
  
  public const CONTENT_CATEGORY_CONTENT_CATEGORY_VIDEO = 'CONTENT_CATEGORY_VIDEO';
  
  public const RAW_DOCUMENT_FILE_TYPE_RAW_DOCUMENT_FILE_TYPE_UNSPECIFIED = 'RAW_DOCUMENT_FILE_TYPE_UNSPECIFIED';
  
  public const RAW_DOCUMENT_FILE_TYPE_RAW_DOCUMENT_FILE_TYPE_PDF = 'RAW_DOCUMENT_FILE_TYPE_PDF';
  
  public const RAW_DOCUMENT_FILE_TYPE_RAW_DOCUMENT_FILE_TYPE_DOCX = 'RAW_DOCUMENT_FILE_TYPE_DOCX';
  
  public const RAW_DOCUMENT_FILE_TYPE_RAW_DOCUMENT_FILE_TYPE_XLSX = 'RAW_DOCUMENT_FILE_TYPE_XLSX';
  
  public const RAW_DOCUMENT_FILE_TYPE_RAW_DOCUMENT_FILE_TYPE_PPTX = 'RAW_DOCUMENT_FILE_TYPE_PPTX';
  
  public const RAW_DOCUMENT_FILE_TYPE_RAW_DOCUMENT_FILE_TYPE_TEXT = 'RAW_DOCUMENT_FILE_TYPE_TEXT';
  
  public const RAW_DOCUMENT_FILE_TYPE_RAW_DOCUMENT_FILE_TYPE_TIFF = 'RAW_DOCUMENT_FILE_TYPE_TIFF';
  protected $collection_key = 'properties';
  protected $cloudAiDocumentType = GoogleCloudDocumentaiV1Document::class;
  protected $cloudAiDocumentDataType = '';
  
  public $contentCategory;
  
  public $createTime;
  
  public $creator;
  
  public $displayName;
  
  public $displayUri;
  
  public $dispositionTime;
  
  public $documentSchemaName;
  
  public $inlineRawDocument;
  
  public $legalHold;
  
  public $name;
  
  public $plainText;
  protected $propertiesType = GoogleCloudContentwarehouseV1Property::class;
  protected $propertiesDataType = 'array';
  
  public $rawDocumentFileType;
  
  public $rawDocumentPath;
  
  public $referenceId;
  
  public $textExtractionDisabled;
  
  public $textExtractionEnabled;
  
  public $title;
  
  public $updateTime;
  
  public $updater;

  
  public function setCloudAiDocument(GoogleCloudDocumentaiV1Document $cloudAiDocument)
  {
    $this->cloudAiDocument = $cloudAiDocument;
  }
  
  public function getCloudAiDocument()
  {
    return $this->cloudAiDocument;
  }
  
  public function setContentCategory($contentCategory)
  {
    $this->contentCategory = $contentCategory;
  }
  
  public function getContentCategory()
  {
    return $this->contentCategory;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDisplayUri($displayUri)
  {
    $this->displayUri = $displayUri;
  }
  
  public function getDisplayUri()
  {
    return $this->displayUri;
  }
  
  public function setDispositionTime($dispositionTime)
  {
    $this->dispositionTime = $dispositionTime;
  }
  
  public function getDispositionTime()
  {
    return $this->dispositionTime;
  }
  
  public function setDocumentSchemaName($documentSchemaName)
  {
    $this->documentSchemaName = $documentSchemaName;
  }
  
  public function getDocumentSchemaName()
  {
    return $this->documentSchemaName;
  }
  
  public function setInlineRawDocument($inlineRawDocument)
  {
    $this->inlineRawDocument = $inlineRawDocument;
  }
  
  public function getInlineRawDocument()
  {
    return $this->inlineRawDocument;
  }
  
  public function setLegalHold($legalHold)
  {
    $this->legalHold = $legalHold;
  }
  
  public function getLegalHold()
  {
    return $this->legalHold;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlainText($plainText)
  {
    $this->plainText = $plainText;
  }
  
  public function getPlainText()
  {
    return $this->plainText;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setRawDocumentFileType($rawDocumentFileType)
  {
    $this->rawDocumentFileType = $rawDocumentFileType;
  }
  
  public function getRawDocumentFileType()
  {
    return $this->rawDocumentFileType;
  }
  
  public function setRawDocumentPath($rawDocumentPath)
  {
    $this->rawDocumentPath = $rawDocumentPath;
  }
  
  public function getRawDocumentPath()
  {
    return $this->rawDocumentPath;
  }
  
  public function setReferenceId($referenceId)
  {
    $this->referenceId = $referenceId;
  }
  
  public function getReferenceId()
  {
    return $this->referenceId;
  }
  
  public function setTextExtractionDisabled($textExtractionDisabled)
  {
    $this->textExtractionDisabled = $textExtractionDisabled;
  }
  
  public function getTextExtractionDisabled()
  {
    return $this->textExtractionDisabled;
  }
  
  public function setTextExtractionEnabled($textExtractionEnabled)
  {
    $this->textExtractionEnabled = $textExtractionEnabled;
  }
  
  public function getTextExtractionEnabled()
  {
    return $this->textExtractionEnabled;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpdater($updater)
  {
    $this->updater = $updater;
  }
  
  public function getUpdater()
  {
    return $this->updater;
  }
}


class_alias(GoogleCloudContentwarehouseV1Document::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1Document');
