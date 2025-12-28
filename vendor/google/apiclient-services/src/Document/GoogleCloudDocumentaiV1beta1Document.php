<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1Document extends \Google\Collection
{
  protected $collection_key = 'textStyles';
  protected $chunkedDocumentType = GoogleCloudDocumentaiV1beta1DocumentChunkedDocument::class;
  protected $chunkedDocumentDataType = '';
  
  public $content;
  protected $documentLayoutType = GoogleCloudDocumentaiV1beta1DocumentDocumentLayout::class;
  protected $documentLayoutDataType = '';
  protected $entitiesType = GoogleCloudDocumentaiV1beta1DocumentEntity::class;
  protected $entitiesDataType = 'array';
  protected $entityRelationsType = GoogleCloudDocumentaiV1beta1DocumentEntityRelation::class;
  protected $entityRelationsDataType = 'array';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $mimeType;
  protected $pagesType = GoogleCloudDocumentaiV1beta1DocumentPage::class;
  protected $pagesDataType = 'array';
  protected $revisionsType = GoogleCloudDocumentaiV1beta1DocumentRevision::class;
  protected $revisionsDataType = 'array';
  protected $shardInfoType = GoogleCloudDocumentaiV1beta1DocumentShardInfo::class;
  protected $shardInfoDataType = '';
  
  public $text;
  protected $textChangesType = GoogleCloudDocumentaiV1beta1DocumentTextChange::class;
  protected $textChangesDataType = 'array';
  protected $textStylesType = GoogleCloudDocumentaiV1beta1DocumentStyle::class;
  protected $textStylesDataType = 'array';
  
  public $uri;

  
  public function setChunkedDocument(GoogleCloudDocumentaiV1beta1DocumentChunkedDocument $chunkedDocument)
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
  
  public function setDocumentLayout(GoogleCloudDocumentaiV1beta1DocumentDocumentLayout $documentLayout)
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
  
  public function setShardInfo(GoogleCloudDocumentaiV1beta1DocumentShardInfo $shardInfo)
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


class_alias(GoogleCloudDocumentaiV1beta1Document::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1Document');
