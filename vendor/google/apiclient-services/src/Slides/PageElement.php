<?php


namespace Google\Service\Slides;

class PageElement extends \Google\Model
{
  
  public $description;
  protected $elementGroupType = Group::class;
  protected $elementGroupDataType = '';
  protected $imageType = Image::class;
  protected $imageDataType = '';
  protected $lineType = Line::class;
  protected $lineDataType = '';
  
  public $objectId;
  protected $shapeType = Shape::class;
  protected $shapeDataType = '';
  protected $sheetsChartType = SheetsChart::class;
  protected $sheetsChartDataType = '';
  protected $sizeType = Size::class;
  protected $sizeDataType = '';
  protected $speakerSpotlightType = SpeakerSpotlight::class;
  protected $speakerSpotlightDataType = '';
  protected $tableType = Table::class;
  protected $tableDataType = '';
  
  public $title;
  protected $transformType = AffineTransform::class;
  protected $transformDataType = '';
  protected $videoType = Video::class;
  protected $videoDataType = '';
  protected $wordArtType = WordArt::class;
  protected $wordArtDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setElementGroup(Group $elementGroup)
  {
    $this->elementGroup = $elementGroup;
  }
  
  public function getElementGroup()
  {
    return $this->elementGroup;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setLine(Line $line)
  {
    $this->line = $line;
  }
  
  public function getLine()
  {
    return $this->line;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setShape(Shape $shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
  
  public function setSheetsChart(SheetsChart $sheetsChart)
  {
    $this->sheetsChart = $sheetsChart;
  }
  
  public function getSheetsChart()
  {
    return $this->sheetsChart;
  }
  
  public function setSize(Size $size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSpeakerSpotlight(SpeakerSpotlight $speakerSpotlight)
  {
    $this->speakerSpotlight = $speakerSpotlight;
  }
  
  public function getSpeakerSpotlight()
  {
    return $this->speakerSpotlight;
  }
  
  public function setTable(Table $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTransform(AffineTransform $transform)
  {
    $this->transform = $transform;
  }
  
  public function getTransform()
  {
    return $this->transform;
  }
  
  public function setVideo(Video $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
  
  public function setWordArt(WordArt $wordArt)
  {
    $this->wordArt = $wordArt;
  }
  
  public function getWordArt()
  {
    return $this->wordArt;
  }
}


class_alias(PageElement::class, 'Google_Service_Slides_PageElement');
