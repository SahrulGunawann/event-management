<?php


namespace Google\Service\Forms;

class Item extends \Google\Model
{
  
  public $description;
  protected $imageItemType = ImageItem::class;
  protected $imageItemDataType = '';
  
  public $itemId;
  protected $pageBreakItemType = PageBreakItem::class;
  protected $pageBreakItemDataType = '';
  protected $questionGroupItemType = QuestionGroupItem::class;
  protected $questionGroupItemDataType = '';
  protected $questionItemType = QuestionItem::class;
  protected $questionItemDataType = '';
  protected $textItemType = TextItem::class;
  protected $textItemDataType = '';
  
  public $title;
  protected $videoItemType = VideoItem::class;
  protected $videoItemDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setImageItem(ImageItem $imageItem)
  {
    $this->imageItem = $imageItem;
  }
  
  public function getImageItem()
  {
    return $this->imageItem;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setPageBreakItem(PageBreakItem $pageBreakItem)
  {
    $this->pageBreakItem = $pageBreakItem;
  }
  
  public function getPageBreakItem()
  {
    return $this->pageBreakItem;
  }
  
  public function setQuestionGroupItem(QuestionGroupItem $questionGroupItem)
  {
    $this->questionGroupItem = $questionGroupItem;
  }
  
  public function getQuestionGroupItem()
  {
    return $this->questionGroupItem;
  }
  
  public function setQuestionItem(QuestionItem $questionItem)
  {
    $this->questionItem = $questionItem;
  }
  
  public function getQuestionItem()
  {
    return $this->questionItem;
  }
  
  public function setTextItem(TextItem $textItem)
  {
    $this->textItem = $textItem;
  }
  
  public function getTextItem()
  {
    return $this->textItem;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVideoItem(VideoItem $videoItem)
  {
    $this->videoItem = $videoItem;
  }
  
  public function getVideoItem()
  {
    return $this->videoItem;
  }
}


class_alias(Item::class, 'Google_Service_Forms_Item');
