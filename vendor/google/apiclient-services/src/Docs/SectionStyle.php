<?php


namespace Google\Service\Docs;

class SectionStyle extends \Google\Collection
{
  
  public const COLUMN_SEPARATOR_STYLE_COLUMN_SEPARATOR_STYLE_UNSPECIFIED = 'COLUMN_SEPARATOR_STYLE_UNSPECIFIED';
  
  public const COLUMN_SEPARATOR_STYLE_NONE = 'NONE';
  
  public const COLUMN_SEPARATOR_STYLE_BETWEEN_EACH_COLUMN = 'BETWEEN_EACH_COLUMN';
  
  public const CONTENT_DIRECTION_CONTENT_DIRECTION_UNSPECIFIED = 'CONTENT_DIRECTION_UNSPECIFIED';
  
  public const CONTENT_DIRECTION_LEFT_TO_RIGHT = 'LEFT_TO_RIGHT';
  
  public const CONTENT_DIRECTION_RIGHT_TO_LEFT = 'RIGHT_TO_LEFT';
  
  public const SECTION_TYPE_SECTION_TYPE_UNSPECIFIED = 'SECTION_TYPE_UNSPECIFIED';
  
  public const SECTION_TYPE_CONTINUOUS = 'CONTINUOUS';
  
  public const SECTION_TYPE_NEXT_PAGE = 'NEXT_PAGE';
  protected $collection_key = 'columnProperties';
  protected $columnPropertiesType = SectionColumnProperties::class;
  protected $columnPropertiesDataType = 'array';
  
  public $columnSeparatorStyle;
  
  public $contentDirection;
  
  public $defaultFooterId;
  
  public $defaultHeaderId;
  
  public $evenPageFooterId;
  
  public $evenPageHeaderId;
  
  public $firstPageFooterId;
  
  public $firstPageHeaderId;
  
  public $flipPageOrientation;
  protected $marginBottomType = Dimension::class;
  protected $marginBottomDataType = '';
  protected $marginFooterType = Dimension::class;
  protected $marginFooterDataType = '';
  protected $marginHeaderType = Dimension::class;
  protected $marginHeaderDataType = '';
  protected $marginLeftType = Dimension::class;
  protected $marginLeftDataType = '';
  protected $marginRightType = Dimension::class;
  protected $marginRightDataType = '';
  protected $marginTopType = Dimension::class;
  protected $marginTopDataType = '';
  
  public $pageNumberStart;
  
  public $sectionType;
  
  public $useFirstPageHeaderFooter;

  
  public function setColumnProperties($columnProperties)
  {
    $this->columnProperties = $columnProperties;
  }
  
  public function getColumnProperties()
  {
    return $this->columnProperties;
  }
  
  public function setColumnSeparatorStyle($columnSeparatorStyle)
  {
    $this->columnSeparatorStyle = $columnSeparatorStyle;
  }
  
  public function getColumnSeparatorStyle()
  {
    return $this->columnSeparatorStyle;
  }
  
  public function setContentDirection($contentDirection)
  {
    $this->contentDirection = $contentDirection;
  }
  
  public function getContentDirection()
  {
    return $this->contentDirection;
  }
  
  public function setDefaultFooterId($defaultFooterId)
  {
    $this->defaultFooterId = $defaultFooterId;
  }
  
  public function getDefaultFooterId()
  {
    return $this->defaultFooterId;
  }
  
  public function setDefaultHeaderId($defaultHeaderId)
  {
    $this->defaultHeaderId = $defaultHeaderId;
  }
  
  public function getDefaultHeaderId()
  {
    return $this->defaultHeaderId;
  }
  
  public function setEvenPageFooterId($evenPageFooterId)
  {
    $this->evenPageFooterId = $evenPageFooterId;
  }
  
  public function getEvenPageFooterId()
  {
    return $this->evenPageFooterId;
  }
  
  public function setEvenPageHeaderId($evenPageHeaderId)
  {
    $this->evenPageHeaderId = $evenPageHeaderId;
  }
  
  public function getEvenPageHeaderId()
  {
    return $this->evenPageHeaderId;
  }
  
  public function setFirstPageFooterId($firstPageFooterId)
  {
    $this->firstPageFooterId = $firstPageFooterId;
  }
  
  public function getFirstPageFooterId()
  {
    return $this->firstPageFooterId;
  }
  
  public function setFirstPageHeaderId($firstPageHeaderId)
  {
    $this->firstPageHeaderId = $firstPageHeaderId;
  }
  
  public function getFirstPageHeaderId()
  {
    return $this->firstPageHeaderId;
  }
  
  public function setFlipPageOrientation($flipPageOrientation)
  {
    $this->flipPageOrientation = $flipPageOrientation;
  }
  
  public function getFlipPageOrientation()
  {
    return $this->flipPageOrientation;
  }
  
  public function setMarginBottom(Dimension $marginBottom)
  {
    $this->marginBottom = $marginBottom;
  }
  
  public function getMarginBottom()
  {
    return $this->marginBottom;
  }
  
  public function setMarginFooter(Dimension $marginFooter)
  {
    $this->marginFooter = $marginFooter;
  }
  
  public function getMarginFooter()
  {
    return $this->marginFooter;
  }
  
  public function setMarginHeader(Dimension $marginHeader)
  {
    $this->marginHeader = $marginHeader;
  }
  
  public function getMarginHeader()
  {
    return $this->marginHeader;
  }
  
  public function setMarginLeft(Dimension $marginLeft)
  {
    $this->marginLeft = $marginLeft;
  }
  
  public function getMarginLeft()
  {
    return $this->marginLeft;
  }
  
  public function setMarginRight(Dimension $marginRight)
  {
    $this->marginRight = $marginRight;
  }
  
  public function getMarginRight()
  {
    return $this->marginRight;
  }
  
  public function setMarginTop(Dimension $marginTop)
  {
    $this->marginTop = $marginTop;
  }
  
  public function getMarginTop()
  {
    return $this->marginTop;
  }
  
  public function setPageNumberStart($pageNumberStart)
  {
    $this->pageNumberStart = $pageNumberStart;
  }
  
  public function getPageNumberStart()
  {
    return $this->pageNumberStart;
  }
  
  public function setSectionType($sectionType)
  {
    $this->sectionType = $sectionType;
  }
  
  public function getSectionType()
  {
    return $this->sectionType;
  }
  
  public function setUseFirstPageHeaderFooter($useFirstPageHeaderFooter)
  {
    $this->useFirstPageHeaderFooter = $useFirstPageHeaderFooter;
  }
  
  public function getUseFirstPageHeaderFooter()
  {
    return $this->useFirstPageHeaderFooter;
  }
}


class_alias(SectionStyle::class, 'Google_Service_Docs_SectionStyle');
