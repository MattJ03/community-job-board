

export function useFormattedDate() {
    const formatDate = (DateString) => {
        if(!DateString) return '';
        return new Date(DateString).toLocaleDateString('en-GB', {
            day: '2-digit',
            month: "long",
            year: '4-digit',
        });
    };
    return { formatDate };
}

