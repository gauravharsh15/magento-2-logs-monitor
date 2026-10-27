<?php
namespace Gaurav\LogMonitor\Model\ResourceModel\Alert\Grid;

use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;

/**
 * Admin grid collection (table and resource model are set in di.xml).
 *
 * Selects only the columns the grid shows. full_trace (up to 20 KB a row) is
 * needed by the View Trace page alone; selecting it here would send it to the
 * browser with every grid page, and a mass action loads every selected row
 * through this collection just to collect their IDs - for "Select All" that
 * meant every stored trace in PHP memory at once.
 */
class Collection extends SearchResult
{
    protected function _initSelect()
    {
        parent::_initSelect();
        // entity_id is always included as the ID field.
        $this->addFieldToSelect([
            'severity',
            'log_file',
            'error_preview',
            'occurrence_count',
            'is_notified',
            'first_seen_at',
            'last_seen_at',
            'last_notified_at',
        ]);
        return $this;
    }
}
