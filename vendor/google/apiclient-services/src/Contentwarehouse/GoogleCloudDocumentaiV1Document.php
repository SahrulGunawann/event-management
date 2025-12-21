<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1Document extends \Google\Collection
{
  protected $collection_key = 'textStyles';
  protected $chunkedDocumentType = GoogleCloudDocumentaiV1DocumentChunkedDocument::class;
  protected $chunkedDocumentDataType = '';
  
  public $content;
  protected $documentLayoutType = GoogleCloudDocumentaiV1DocumentDocumentLayout::class;
  protected $documentLayoutDataType = '';
  protected $entitiesType = GoogleCloudDocumentaiV1DocumentEntity::class;
  protected $entitiesDataType = 'array';
  protected $entityRelationsType = GoogleCloudDocumentaiV1DocumentEntityRelation::class;
  protected $entityRelationsDataType = 'array';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $mimeType;
  protected $pagesType = GoogleCloudDocumentaiV1DocumentPage::class;
  protected $pagesDataType = 'array';
  protected $revisionsType = GoogleCloudDocumentaiV1DocumentRevision::class;
  protected $revisionsDataType = 'array';
  protected $shardInfoType = GoogleCloudDocumentaiV1DocumentShardInfo::class;
  protected $shardInfoDataType = '';
  
  public $text;
  protected $textChangesType = GoogleCloudDocumentaiV1DocumentTextChange::class;
  protected $textChangesDataType = 'array';
  protected $textStylesType = GoogleCloudDocumentaiV1DocumentStyle::class;
  protected $textStylesDataType = 'array';
  
  public $uri;

  
  public function setChunkedDocument(GoogleCloudDocumentaiV1DocumentChunkedDocument $chunkedDocument)
  {
    $this->chunkedDocument = $chunkedDocument;
  }
  
  public function getChunkedDocument()
  {
    return $this->chunkedDocument;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDocumentLayout(GoogleCloudDocumentaiV1DocumentDocumentLayout $documentLayout)
  {
    $this->documentLayout = $documentLayout;
  }
  
  public function getDocumentLayout()
  {
    return $this->documentLayout;
  }
  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setEntityRelations($entityRelations)
  {
    $this->entityRelations = $entityRelations;
  }
  
  public function getEntityRelations()
  {
    return $this->entityRelations;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setPages($pages)
  {
    $this->pages = $pages;
  }
  
  public function getPages()
  {
    return $this->pages;
  }
  
  public function setRevisions($revisions)
  {
    $this->revisions = $revisions;
  }
  
  public function getRevisions()
  {
    return $this->revisions;
  }
  
  public function setShardInfo(GoogleCloudDocumentaiV1DocumentShardInfo $shardInfo)
  {
    $this->shardInfo = $shardInfo;
  }
  
  public function getShardInfo()
  {
    return $this->shardInfo;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTextChanges($textChanges)
  {
    $this->textChanges = $textChanges;
  }
  
  public function getTextChanges()
  {
    return $this->textChanges;
  }
  
  public function setTextStyles($textStyles)
  {
    $this->textStyles = $textStyles;
  }
  
  public function getTextStyles()
  {
    return $this->textStyles;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDocumentaiV1Document::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1Document');
