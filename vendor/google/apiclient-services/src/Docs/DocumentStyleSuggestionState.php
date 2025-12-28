<?php


namespace Google\Service\Docs;

class DocumentStyleSuggestionState extends \Google\Model
{
  protected $backgroundSuggestionStateType = BackgroundSuggestionState::class;
  protected $backgroundSuggestionStateDataType = '';
  
  public $defaultFooterIdSuggested;
  
  public $defaultHeaderIdSuggested;
  
  public $evenPageFooterIdSuggested;
  
  public $evenPageHeaderIdSuggested;
  
  public $firstPageFooterIdSuggested;
  
  public $firstPageHeaderIdSuggested;
  
  public $flipPageOrientationSuggested;
  
  public $marginBottomSuggested;
  
  public $marginFooterSuggested;
  
  public $marginHeaderSuggested;
  
  public $marginLeftSuggested;
  
  public $marginRightSuggested;
  
  public $marginTopSuggested;
  
  public $pageNumberStartSuggested;
  protected $pageSizeSuggestionStateType = SizeSuggestionState::class;
  protected $pageSizeSuggestionStateDataType = '';
  
  public $useCustomHeaderFooterMarginsSuggested;
  
  public $useEvenPageHeaderFooterSuggested;
  
  public $useFirstPageHeaderFooterSuggested;

  
  public function setBackgroundSuggestionState(BackgroundSuggestionState $backgroundSuggestionState)
  {
    $this->backgroundSuggestionState = $backgroundSuggestionState;
  }
  
  public function getBackgroundSuggestionState()
  {
    return $this->backgroundSuggestionState;
  }
  
  public function setDefaultFooterIdSuggested($defaultFooterIdSuggested)
  {
    $this->defaultFooterIdSuggested = $defaultFooterIdSuggested;
  }
  
  public function getDefaultFooterIdSuggested()
  {
    return $this->defaultFooterIdSuggested;
  }
  
  public function setDefaultHeaderIdSuggested($defaultHeaderIdSuggested)
  {
    $this->defaultHeaderIdSuggested = $defaultHeaderIdSuggested;
  }
  
  public function getDefaultHeaderIdSuggested()
  {
    return $this->defaultHeaderIdSuggested;
  }
  
  public function setEvenPageFooterIdSuggested($evenPageFooterIdSuggested)
  {
    $this->evenPageFooterIdSuggested = $evenPageFooterIdSuggested;
  }
  
  public function getEvenPageFooterIdSuggested()
  {
    return $this->evenPageFooterIdSuggested;
  }
  
  public function setEvenPageHeaderIdSuggested($evenPageHeaderIdSuggested)
  {
    $this->evenPageHeaderIdSuggested = $evenPageHeaderIdSuggested;
  }
  
  public function getEvenPageHeaderIdSuggested()
  {
    return $this->evenPageHeaderIdSuggested;
  }
  
  public function setFirstPageFooterIdSuggested($firstPageFooterIdSuggested)
  {
    $this->firstPageFooterIdSuggested = $firstPageFooterIdSuggested;
  }
  
  public function getFirstPageFooterIdSuggested()
  {
    return $this->firstPageFooterIdSuggested;
  }
  
  public function setFirstPageHeaderIdSuggested($firstPageHeaderIdSuggested)
  {
    $this->firstPageHeaderIdSuggested = $firstPageHeaderIdSuggested;
  }
  
  public function getFirstPageHeaderIdSuggested()
  {
    return $this->firstPageHeaderIdSuggested;
  }
  
  public function setFlipPageOrientationSuggested($flipPageOrientationSuggested)
  {
    $this->flipPageOrientationSuggested = $flipPageOrientationSuggested;
  }
  
  public function getFlipPageOrientationSuggested()
  {
    return $this->flipPageOrientationSuggested;
  }
  
  public function setMarginBottomSuggested($marginBottomSuggested)
  {
    $this->marginBottomSuggested = $marginBottomSuggested;
  }
  
  public function getMarginBottomSuggested()
  {
    return $this->marginBottomSuggested;
  }
  
  public function setMarginFooterSuggested($marginFooterSuggested)
  {
    $this->marginFooterSuggested = $marginFooterSuggested;
  }
  
  public function getMarginFooterSuggested()
  {
    return $this->marginFooterSuggested;
  }
  
  public function setMarginHeaderSuggested($marginHeaderSuggested)
  {
    $this->marginHeaderSuggested = $marginHeaderSuggested;
  }
  
  public function getMarginHeaderSuggested()
  {
    return $this->marginHeaderSuggested;
  }
  
  public function setMarginLeftSuggested($marginLeftSuggested)
  {
    $this->marginLeftSuggested = $marginLeftSuggested;
  }
  
  public function getMarginLeftSuggested()
  {
    return $this->marginLeftSuggested;
  }
  
  public function setMarginRightSuggested($marginRightSuggested)
  {
    $this->marginRightSuggested = $marginRightSuggested;
  }
  
  public function getMarginRightSuggested()
  {
    return $this->marginRightSuggested;
  }
  
  public function setMarginTopSuggested($marginTopSuggested)
  {
    $this->marginTopSuggested = $marginTopSuggested;
  }
  
  public function getMarginTopSuggested()
  {
    return $this->marginTopSuggested;
  }
  
  public function setPageNumberStartSuggested($pageNumberStartSuggested)
  {
    $this->pageNumberStartSuggested = $pageNumberStartSuggested;
  }
  
  public function getPageNumberStartSuggested()
  {
    return $this->pageNumberStartSuggested;
  }
  
  public function setPageSizeSuggestionState(SizeSuggestionState $pageSizeSuggestionState)
  {
    $this->pageSizeSuggestionState = $pageSizeSuggestionState;
  }
  
  public function getPageSizeSuggestionState()
  {
    return $this->pageSizeSuggestionState;
  }
  
  public function setUseCustomHeaderFooterMarginsSuggested($useCustomHeaderFooterMarginsSuggested)
  {
    $this->useCustomHeaderFooterMarginsSuggested = $useCustomHeaderFooterMarginsSuggested;
  }
  
  public function getUseCustomHeaderFooterMarginsSuggested()
  {
    return $this->useCustomHeaderFooterMarginsSuggested;
  }
  
  public function setUseEvenPageHeaderFooterSuggested($useEvenPageHeaderFooterSuggested)
  {
    $this->useEvenPageHeaderFooterSuggested = $useEvenPageHeaderFooterSuggested;
  }
  
  public function getUseEvenPageHeaderFooterSuggested()
  {
    return $this->useEvenPageHeaderFooterSuggested;
  }
  
  public function setUseFirstPageHeaderFooterSuggested($useFirstPageHeaderFooterSuggested)
  {
    $this->useFirstPageHeaderFooterSuggested = $useFirstPageHeaderFooterSuggested;
  }
  
  public function getUseFirstPageHeaderFooterSuggested()
  {
    return $this->useFirstPageHeaderFooterSuggested;
  }
}


class_alias(DocumentStyleSuggestionState::class, 'Google_Service_Docs_DocumentStyleSuggestionState');
