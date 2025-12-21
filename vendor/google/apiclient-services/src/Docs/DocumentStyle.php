<?php


namespace Google\Service\Docs;

class DocumentStyle extends \Google\Model
{
  protected $backgroundType = Background::class;
  protected $backgroundDataType = '';
  
  public $defaultFooterId;
  
  public $defaultHeaderId;
  protected $documentFormatType = DocumentFormat::class;
  protected $documentFormatDataType = '';
  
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
  protected $pageSizeType = Size::class;
  protected $pageSizeDataType = '';
  
  public $useCustomHeaderFooterMargins;
  
  public $useEvenPageHeaderFooter;
  
  public $useFirstPageHeaderFooter;

  
  public function setBackground(Background $background)
  {
    $this->background = $background;
  }
  
  public function getBackground()
  {
    return $this->background;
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
  
  public function setDocumentFormat(DocumentFormat $documentFormat)
  {
    $this->documentFormat = $documentFormat;
  }
  
  public function getDocumentFormat()
  {
    return $this->documentFormat;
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
  
  public function setPageSize(Size $pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setUseCustomHeaderFooterMargins($useCustomHeaderFooterMargins)
  {
    $this->useCustomHeaderFooterMargins = $useCustomHeaderFooterMargins;
  }
  
  public function getUseCustomHeaderFooterMargins()
  {
    return $this->useCustomHeaderFooterMargins;
  }
  
  public function setUseEvenPageHeaderFooter($useEvenPageHeaderFooter)
  {
    $this->useEvenPageHeaderFooter = $useEvenPageHeaderFooter;
  }
  
  public function getUseEvenPageHeaderFooter()
  {
    return $this->useEvenPageHeaderFooter;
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


class_alias(DocumentStyle::class, 'Google_Service_Docs_DocumentStyle');
