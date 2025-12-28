<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedWidget extends \Google\Model
{
  protected $buttonListType = AppsDynamiteSharedButtonList::class;
  protected $buttonListDataType = '';
  public $buttonList;
  protected $columnsType = AppsDynamiteSharedColumns::class;
  protected $columnsDataType = '';
  public $columns;
  protected $dateTimePickerType = AppsDynamiteSharedDateTimePicker::class;
  protected $dateTimePickerDataType = '';
  public $dateTimePicker;
  protected $decoratedTextType = AppsDynamiteSharedDecoratedText::class;
  protected $decoratedTextDataType = '';
  public $decoratedText;
  protected $dividerType = AppsDynamiteSharedDivider::class;
  protected $dividerDataType = '';
  public $divider;
  protected $gridType = AppsDynamiteSharedGrid::class;
  protected $gridDataType = '';
  public $grid;
  
  public $horizontalAlignment;
  protected $imageType = AppsDynamiteSharedImage::class;
  protected $imageDataType = '';
  public $image;
  protected $selectionInputType = AppsDynamiteSharedSelectionInput::class;
  protected $selectionInputDataType = '';
  public $selectionInput;
  protected $textInputType = AppsDynamiteSharedTextInput::class;
  protected $textInputDataType = '';
  public $textInput;
  protected $textParagraphType = AppsDynamiteSharedTextParagraph::class;
  protected $textParagraphDataType = '';
  public $textParagraph;

  
  public function setButtonList(AppsDynamiteSharedButtonList $buttonList)
  {
    $this->buttonList = $buttonList;
  }
  
  public function getButtonList()
  {
    return $this->buttonList;
  }
  
  public function setColumns(AppsDynamiteSharedColumns $columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setDateTimePicker(AppsDynamiteSharedDateTimePicker $dateTimePicker)
  {
    $this->dateTimePicker = $dateTimePicker;
  }
  
  public function getDateTimePicker()
  {
    return $this->dateTimePicker;
  }
  
  public function setDecoratedText(AppsDynamiteSharedDecoratedText $decoratedText)
  {
    $this->decoratedText = $decoratedText;
  }
  
  public function getDecoratedText()
  {
    return $this->decoratedText;
  }
  
  public function setDivider(AppsDynamiteSharedDivider $divider)
  {
    $this->divider = $divider;
  }
  
  public function getDivider()
  {
    return $this->divider;
  }
  
  public function setGrid(AppsDynamiteSharedGrid $grid)
  {
    $this->grid = $grid;
  }
  
  public function getGrid()
  {
    return $this->grid;
  }
  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
  
  public function setImage(AppsDynamiteSharedImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setSelectionInput(AppsDynamiteSharedSelectionInput $selectionInput)
  {
    $this->selectionInput = $selectionInput;
  }
  
  public function getSelectionInput()
  {
    return $this->selectionInput;
  }
  
  public function setTextInput(AppsDynamiteSharedTextInput $textInput)
  {
    $this->textInput = $textInput;
  }
  
  public function getTextInput()
  {
    return $this->textInput;
  }
  
  public function setTextParagraph(AppsDynamiteSharedTextParagraph $textParagraph)
  {
    $this->textParagraph = $textParagraph;
  }
  
  public function getTextParagraph()
  {
    return $this->textParagraph;
  }
}


class_alias(AppsDynamiteSharedWidget::class, 'Google_Service_CloudSearch_AppsDynamiteSharedWidget');
