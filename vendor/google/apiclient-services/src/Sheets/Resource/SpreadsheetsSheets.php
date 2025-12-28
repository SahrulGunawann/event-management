<?php


namespace Google\Service\Sheets\Resource;

use Google\Service\Sheets\CopySheetToAnotherSpreadsheetRequest;
use Google\Service\Sheets\SheetProperties;


class SpreadsheetsSheets extends \Google\Service\Resource
{
  
  public function copyTo($spreadsheetId, $sheetId, CopySheetToAnotherSpreadsheetRequest $postBody, $optParams = [])
  {
    $params = ['spreadsheetId' => $spreadsheetId, 'sheetId' => $sheetId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('copyTo', [$params], SheetProperties::class);
  }
}


class_alias(SpreadsheetsSheets::class, 'Google_Service_Sheets_Resource_SpreadsheetsSheets');
