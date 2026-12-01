export const getHeaderHeight = () => {
	let header = document.getElementsByTagName('header')[0]
	
	if (!header) {
		return 0;
	}

	return (
		header.offsetHeight
	);
};

export default getHeaderHeight;