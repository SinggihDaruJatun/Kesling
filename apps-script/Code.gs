/**
 * INCOMPLETE PROTOTYPE — NOT READY FOR DEPLOYMENT OR HOSPITAL USE.
 *
 * All data operations are disabled pending implementation and security tests.
 * Execute-as-accessing-user deployments require each user to have spreadsheet
 * access; Google may not provide an email for some account configurations.
 * Direct spreadsheet access bypasses application roles. This prototype is not
 * a security boundary and is not suitable for operational hospital use.
 * Index.html must be supplied separately by the frontend integration.
 */

function api(action, payload) {
  return { error: 'Backend is incomplete and all data operations are disabled.' };
}

function doGet() {
  return HtmlService.createHtmlOutputFromFile('Index').setTitle('Room Environment Monitoring');
}
