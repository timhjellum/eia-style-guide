class TWIPIndex {
	constructor() {
		const tableRows = document.querySelectorAll('.l-two-col-even tbody tr')
		function changeSelection(new_row, which_table) {
			document.querySelector(`.l-two-col-even table#${which_table} tbody tr.selected`).classList.remove('selected')
			document.querySelector(`.l-two-col-even  tbody tr#${new_row}`).classList.add('selected')
			//	console.log(`.l-two-col-even #${which_table} tbody tr.selected -- .l-two-col-even tbody tr#${new_row}`)
		}
		for (var i = 0; i < tableRows.length; i++) {
			tableRows[i].addEventListener("click", bindClick(i))
		}
		function bindClick(i) {
			return function () {
				const clickedID = tableRows[i].id
				//	console.log("you clicked id " + clickedID)

				switch (clickedID) {
					case "rp_gasoline":
						document.querySelector('#retail_prices img').setAttribute('src', 'images/gcprrets.gif')
						changeSelection(clickedID, "rp")
						break
					case "rp_gasoline_padd1":
						document.querySelector('#retail_prices img').setAttribute('src', 'images/gprrets.gif')
						changeSelection(clickedID, "rp")
						break
					case "rp_gasoline_padd2":
						document.querySelector('#retail_prices img').setAttribute('src', 'images/gprrets.gif')
						changeSelection(clickedID, "rp")
						break
					case "rp_gasoline_padd3":
						document.querySelector('#retail_prices img').setAttribute('src', 'images/gprrets.gif')
						changeSelection(clickedID, "rp")
						break
					case "rp_gasoline_padd4":
						document.querySelector('#retail_prices img').setAttribute('src', 'images/gprrets.gif')
						changeSelection(clickedID, "rp")
						break
					case "rp_gasoline_padd5":
						document.querySelector('#retail_prices img').setAttribute('src', 'images/gprrets.gif')
						changeSelection(clickedID, "rp")
						break
					case "rp_diesel":
						document.querySelector('#retail_prices2 img').setAttribute('src', 'images/dlprrets.gif')
						changeSelection(clickedID, "rp2")
						break
					case "rp_diesel_padd1":
						document.querySelector('#retail_prices2 img').setAttribute('src', 'images/dlprpds.gif')
						changeSelection(clickedID, "rp2")
						break
					case "rp_diesel_padd2":
						document.querySelector('#retail_prices2 img').setAttribute('src', 'images/dlprpds.gif')
						changeSelection(clickedID, "rp2")
						break
					case "rp_diesel_padd3":
						document.querySelector('#retail_prices2 img').setAttribute('src', 'images/dlprpds.gif')
						changeSelection(clickedID, "rp2")
						break
					case "rp_diesel_padd4":
						document.querySelector('#retail_prices2 img').setAttribute('src', 'images/dlprpds.gif')
						changeSelection(clickedID, "rp2")
						break
					case "rp_diesel_padd5":
						document.querySelector('#retail_prices2 img').setAttribute('src', 'images/dlprpds.gif')
						changeSelection(clickedID, "rp2")
						break
					case "rp_heating":
						document.querySelector('#retail_prices3 img').setAttribute('src', 'images/diress.gif')
						changeSelection(clickedID, "rp3")
						break
					case "rp_propane":
						document.querySelector('#retail_prices3 img').setAttribute('src', 'images/prress.gif')
						changeSelection(clickedID, "rp3")
						break
					case "fp_crude":
						document.querySelector('#futures_prices img').setAttribute('src', 'images/crprfuts.gif')
						changeSelection(clickedID, "fp")
						break
					case "fp_gasoline":
						document.querySelector('#futures_prices img').setAttribute('src', 'images/gcprfutnys.gif')
						changeSelection(clickedID, "fp")
						break
					case "fp_heating":
						document.querySelector('#futures_prices img').setAttribute('src', 'images/dhprfutnys.gif')
						changeSelection(clickedID, "fp")
						break
					case "s_crude":
						document.querySelector('#stocks img').setAttribute('src', 'images/crstuss.gif')
						changeSelection(clickedID, "s")
						break
					case "s_gasoline":
						document.querySelector('#stocks img').setAttribute('src', 'images/gtstuss.gif')
						changeSelection(clickedID, "s")
						break
					case "s_distillate":
						document.querySelector('#stocks img').setAttribute('src', 'images/disstuss.gif')
						changeSelection(clickedID, "s")
						break
					case "s_propane":
						document.querySelector('#stocks img').setAttribute('src', 'images/prstuss.gif')
						changeSelection(clickedID, "s")
						break
				}
			}
		}
	}
}
export default TWIPIndex