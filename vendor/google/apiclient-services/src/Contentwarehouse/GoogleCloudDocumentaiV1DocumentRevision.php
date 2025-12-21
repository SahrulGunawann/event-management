<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentRevision extends \Google\Collection
{
  protected $collection_key = 'parentIds';
  
  public $agent;
  
  public $createTime;
  protected $humanReviewType = GoogleCloudDocumentaiV1DocumentRevisionHumanReview::class;
  protected $humanReviewDataType = '';
  
  public $id;
  
  public $parent;
  
  public $parentIds;
  
  public $processor;

  
  public function setAgent($agent)
  {
    $this->agent = $agent;
  }
  
  public function getAgent()
  {
    return $this->agent;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHumanReview(GoogleCloudDocumentaiV1DocumentRevisionHumanReview $humanReview)
  {
    $this->humanReview = $humanReview;
  }
  
  public function getHumanReview()
  {
    return $this->humanReview;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setParentIds($parentIds)
  {
    $this->parentIds = $parentIds;
  }
  
  public function getParentIds()
  {
    return $this->parentIds;
  }
  
  public function setProcessor($processor)
  {
    $this->processor = $processor;
  }
  
  public function getProcessor()
  {
    return $this->processor;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentRevision::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentRevision');
