<?php


namespace Google\Service\Slides;

class Response extends \Google\Model
{
  protected $createImageType = CreateImageResponse::class;
  protected $createImageDataType = '';
  protected $createLineType = CreateLineResponse::class;
  protected $createLineDataType = '';
  protected $createShapeType = CreateShapeResponse::class;
  protected $createShapeDataType = '';
  protected $createSheetsChartType = CreateSheetsChartResponse::class;
  protected $createSheetsChartDataType = '';
  protected $createSlideType = CreateSlideResponse::class;
  protected $createSlideDataType = '';
  protected $createTableType = CreateTableResponse::class;
  protected $createTableDataType = '';
  protected $createVideoType = CreateVideoResponse::class;
  protected $createVideoDataType = '';
  protected $duplicateObjectType = DuplicateObjectResponse::class;
  protected $duplicateObjectDataType = '';
  protected $groupObjectsType = GroupObjectsResponse::class;
  protected $groupObjectsDataType = '';
  protected $replaceAllShapesWithImageType = ReplaceAllShapesWithImageResponse::class;
  protected $replaceAllShapesWithImageDataType = '';
  protected $replaceAllShapesWithSheetsChartType = ReplaceAllShapesWithSheetsChartResponse::class;
  protected $replaceAllShapesWithSheetsChartDataType = '';
  protected $replaceAllTextType = ReplaceAllTextResponse::class;
  protected $replaceAllTextDataType = '';

  
  public function setCreateImage(CreateImageResponse $createImage)
  {
    $this->createImage = $createImage;
  }
  
  public function getCreateImage()
  {
    return $this->createImage;
  }
  
  public function setCreateLine(CreateLineResponse $createLine)
  {
    $this->createLine = $createLine;
  }
  
  public function getCreateLine()
  {
    return $this->createLine;
  }
  
  public function setCreateShape(CreateShapeResponse $createShape)
  {
    $this->createShape = $createShape;
  }
  
  public function getCreateShape()
  {
    return $this->createShape;
  }
  
  public function setCreateSheetsChart(CreateSheetsChartResponse $createSheetsChart)
  {
    $this->createSheetsChart = $createSheetsChart;
  }
  
  public function getCreateSheetsChart()
  {
    return $this->createSheetsChart;
  }
  
  public function setCreateSlide(CreateSlideResponse $createSlide)
  {
    $this->createSlide = $createSlide;
  }
  
  public function getCreateSlide()
  {
    return $this->createSlide;
  }
  
  public function setCreateTable(CreateTableResponse $createTable)
  {
    $this->createTable = $createTable;
  }
  
  public function getCreateTable()
  {
    return $this->createTable;
  }
  
  public function setCreateVideo(CreateVideoResponse $createVideo)
  {
    $this->createVideo = $createVideo;
  }
  
  public function getCreateVideo()
  {
    return $this->createVideo;
  }
  
  public function setDuplicateObject(DuplicateObjectResponse $duplicateObject)
  {
    $this->duplicateObject = $duplicateObject;
  }
  
  public function getDuplicateObject()
  {
    return $this->duplicateObject;
  }
  
  public function setGroupObjects(GroupObjectsResponse $groupObjects)
  {
    $this->groupObjects = $groupObjects;
  }
  
  public function getGroupObjects()
  {
    return $this->groupObjects;
  }
  
  public function setReplaceAllShapesWithImage(ReplaceAllShapesWithImageResponse $replaceAllShapesWithImage)
  {
    $this->replaceAllShapesWithImage = $replaceAllShapesWithImage;
  }
  
  public function getReplaceAllShapesWithImage()
  {
    return $this->replaceAllShapesWithImage;
  }
  
  public function setReplaceAllShapesWithSheetsChart(ReplaceAllShapesWithSheetsChartResponse $replaceAllShapesWithSheetsChart)
  {
    $this->replaceAllShapesWithSheetsChart = $replaceAllShapesWithSheetsChart;
  }
  
  public function getReplaceAllShapesWithSheetsChart()
  {
    return $this->replaceAllShapesWithSheetsChart;
  }
  
  public function setReplaceAllText(ReplaceAllTextResponse $replaceAllText)
  {
    $this->replaceAllText = $replaceAllText;
  }
  
  public function getReplaceAllText()
  {
    return $this->replaceAllText;
  }
}


class_alias(Response::class, 'Google_Service_Slides_Response');
